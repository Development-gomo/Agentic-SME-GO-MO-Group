<?php
/**
 * WebMCP tests: php tests/php/webmcp_test.php
 * Runs the Contact Form 7 filters over six real forms from the live site (tests/php/fixtures/cf7-forms.json)
 * and checks what the Lighthouse WebMCP audits check: every form has toolname + tooldescription, every
 * fillable field has a description, toolnames are unique on a page; plus the origin-trial <meta>.
 */
define('ABSPATH', '/');
$root = dirname(__DIR__, 2);

// ── Minimal WordPress / CF7 stubs ──
$options = []; $filters = []; $actions = []; $singular = false; $front = false; $title = ''; $wpml = null;
function get_option($k, $d = false) { return $GLOBALS['options'][$k] ?? $d; }
function add_action($h, $cb, $p = 10) { $GLOBALS['actions'][$h][] = [$cb, $p]; }
function add_filter($h, $cb, $p = 10) { $GLOBALS['filters'][$h][] = [$cb, $p]; }
function apply_filters($h, $v, ...$a) {
    if ($h === 'wpml_current_language') { return $GLOBALS['wpml']; }
    foreach ($GLOBALS['filters'][$h] ?? [] as [$cb]) { $v = $cb($v, ...$a); }
    return $v;
}
function is_admin() { return false; }
function is_singular() { return $GLOBALS['singular']; }
function is_front_page() { return $GLOBALS['front']; }
function get_queried_object_id() { return 123; }
function get_the_title($id) { return $GLOBALS['title']; }
function wp_strip_all_tags($s) { return strip_tags($s); }
function determine_locale() { return 'en_US'; }
class WPCF7_ContactForm {
    public static $cur;
    private $id, $locale;
    function __construct($id, $locale = '') { $this->id = $id; $this->locale = $locale; }
    static function get_current() { return self::$cur; }
    function id() { return $this->id; }
    function locale() { return $this->locale; }
}
require "$root/gomo-api/includes/class-webmcp.php";
GOMO_API_WebMCP::init();

$fail = 0; $n = 0;
function check(string $name, bool $ok, string $detail = '') {
    global $fail, $n; $n++;
    if (!$ok) $fail++;
    printf("%s %s%s\n", $ok ? 'PASS' : 'FAIL', $name, $ok || $detail === '' ? '' : "  — $detail");
}
function new_page() { // a fresh page render: new filter instance, so toolname de-duplication restarts
    $GLOBALS['filters'] = []; $GLOBALS['actions'] = [];
    GOMO_API_WebMCP::init();
}
function render(int $id, string $lang, string $elements): array {
    $GLOBALS['wpml'] = $lang;
    WPCF7_ContactForm::$cur = new WPCF7_ContactForm($id);
    $atts = apply_filters('wpcf7_form_additional_atts', []);
    $html = apply_filters('wpcf7_form_elements', $elements);
    return [$atts, $html];
}
/** Named fields a WebMCP agent fills: name → [tag, type, toolparamdescription|null] */
function fields(string $html): array {
    $out = [];
    preg_match_all('~<(input|textarea|select)\b([^>]*)>~i', $html, $m, PREG_SET_ORDER);
    foreach ($m as [$all, $tag, $attrs]) {
        if (!preg_match('~\sname="([^"]+)"~', $attrs, $nm)) continue;
        $type = preg_match('~\stype="([^"]+)"~', $attrs, $t) ? $t[1] : $tag;
        if (in_array($type, ['hidden', 'submit'], true)) continue;
        $d = preg_match_all('~\stoolparamdescription="([^"]*)"~', $attrs, $dm) ? $dm[1] : [];
        $out[$nm[1]] = [$tag, $type, $d];
    }
    return $out;
}

$forms = json_decode(file_get_contents(__DIR__ . '/fixtures/cf7-forms.json'), true);
check('fixture has 6 real forms', count($forms) === 6);

// ── Every form becomes a valid declarative tool ──
foreach ($forms as $f) {
    new_page();
    [$atts, $html] = render($f['id'], $f['lang'], $f['elements']);
    $tn = $atts['toolname'] ?? '';
    check("form {$f['id']}: toolname + tooldescription", preg_match('~^[a-z][a-z0-9_]*$~', $tn) === 1 && trim($atts['tooldescription'] ?? '') !== '', json_encode($atts));
    check("form {$f['id']}: no toolautosubmit (visitor clicks Send)", !array_key_exists('toolautosubmit', $atts) && stripos($html, 'toolautosubmit') === false);
    $missing = []; $dupes = [];
    foreach (fields($html) as $name => [$tag, $type, $d]) {
        if (count($d) > 1) $dupes[] = $name;
        if (count($d) !== 1 || trim(html_entity_decode($d[0])) === '') $missing[] = $name;
    }
    check("form {$f['id']}: every field described once", !$missing && !$dupes, 'missing: ' . implode(',', $missing) . ' dupes: ' . implode(',', $dupes));
    $hp = fields($html)['wpcf7_hp_field'][2][0] ?? '';
    $hp_ok = $f['lang'] === 'sv' ? stripos($hp, 'lämna alltid tomt') !== false : stripos($hp, 'always leave this empty') !== false;
    check("form {$f['id']}: honeypot says leave empty ({$f['lang']})", $hp_ok, $hp);
    $stripped = preg_replace('~ toolparamdescription="[^"]*"~', '', $html);
    check("form {$f['id']}: markup otherwise unchanged", $stripped === $f['elements']);
    [, $again] = render($f['id'], $f['lang'], $html);
    check("form {$f['id']}: filter is idempotent", $again === $html);
}

// ── Purposes, language and page topic ──
$byId = array_column($forms, null, 'id');
new_page();
[$a] = render(71, 'sv', $byId[71]['elements']);
check('form 71 (SV footer) → contact_gomo_group, Swedish', $a['toolname'] === 'contact_gomo_group' && strpos($a['tooldescription'], 'Skickar ett meddelande') === 0);
[$a] = render(36269, 'en', $byId[36269]['elements']);
check('second form with same purpose on one page → contact_gomo_group_2', $a['toolname'] === 'contact_gomo_group_2', $a['toolname']);

new_page(); $singular = true; $title = 'Agentic Web &amp; <b>AI</b> agents';
[$a] = render(52014, 'en', $byId[52014]['elements']);
check('form 52014 → request_quote with page topic', $a['toolname'] === 'request_quote' && strpos($a['tooldescription'], 'Page topic: Agentic Web & AI agents.') !== false, $a['tooldescription']);
[$a] = render(37137, 'en', $byId[37137]['elements']);
check('form 37137 → apply_for_job', $a['toolname'] === 'apply_for_job');
$singular = false;
new_page();
[$a] = render(52014, 'en', $byId[52014]['elements']);
check('archive / non-singular page → no topic', strpos($a['tooldescription'], 'Page topic') === false);
new_page();
[$a] = render(99999, 'en', $byId[52014]['elements']);
check('unknown form → submit_form', $a['toolname'] === 'submit_form');
$filters['gomo_api_webmcp_form_purpose'][] = [fn($p, $id) => $id === 99999 ? 'download' : $p, 10];
[$a] = render(99999, 'en', $byId[52014]['elements']);
check('purpose filter maps a new form', $a['toolname'] === 'request_download');

$sel = fields(render(52014, 'en', $byId[52014]['elements'])[1]);
check('select described by its first option', ($sel['service-looking-for'][2][0] ?? '') === 'What are you looking for?');
$yt = fields(render(51612, 'en', $byId[51612]['elements'])[1]);
check('"Select a service" kept as description', ($yt['select-service'][2][0] ?? '') === 'Select a service');
$kt = fields(render(2234, 'sv', $byId[2234]['elements'])[1]);
check('country select (generic first option) → fixed Swedish description', ($kt['country'][2][0] ?? '') === 'Land där företaget finns (obligatoriskt)', $kt['country'][2][0] ?? '');
check('placeholder asterisk trimmed, required said in words', ($kt['fname'][2][0] ?? '') === 'Förnamn (obligatoriskt)', $kt['fname'][2][0] ?? '');
$job = fields(render(37137, 'en', $byId[37137]['elements'])[1]);
check('unnamed drag-and-drop file input left untouched', preg_match('~<input[^>]*type="file"[^>]*>~', render(37137, 'en', $byId[37137]['elements'])[1], $fi) === 1 && strpos($fi[0], 'toolparamdescription') === false);

// Required fields: CF7 uses aria-required only, which Chrome doesn't read into the schema.
$reqOk = true; $bad = [];
foreach ($forms as $f) {
    $fs = fields(render($f['id'], $f['lang'], $f['elements'])[1]);
    preg_match_all('~<(?:input|textarea|select)\b[^>]*\sname="([^"]+)"[^>]*>~', $f['elements'], $all, PREG_SET_ORDER);
    foreach ($all as [$tag, $name]) {
        if (!isset($fs[$name]) || $name === 'wpcf7_hp_field' || strpos($name, 'acceptance-') === 0) continue;
        $isReq = strpos($tag, 'aria-required="true"') !== false;
        $says = (bool) preg_match('~\((required|obligatoriskt)\)$~', $fs[$name][2][0] ?? '');
        if ($isReq !== $says) { $reqOk = false; $bad[] = "{$f['id']}:$name"; }
    }
}
check('"(required)" on exactly the aria-required fields, all forms', $reqOk, implode(',', $bad));
check('EN required field', ($sel['your-email'][2][0] ?? '') === 'Email (required)', $sel['your-email'][2][0] ?? '');
check('EN optional field has no suffix', ($sel['company-name'][2][0] ?? '') === 'Company name');
check('required attribute also counts', strpos(GOMO_API_WebMCP::annotate_fields('<input type="text" name="x" placeholder="X" required>', 'en'), 'toolparamdescription="X (required)"') !== false);
$acc = $job['acceptance-689'][2][0] ?? '';
check('consent checkbox: quotes its text and says never tick on their behalf', strpos($acc, 'future job opportunities for up to 10 years') !== false && strpos($acc, 'never tick it on their behalf') !== false, $acc);
$accSv = GOMO_API_WebMCP::annotate_fields('<label><input type="checkbox" name="acceptance-1" value="1"><span class="wpcf7-list-item-label">Ja, kontakta mig</span></label>', 'sv');
check('consent checkbox in Swedish', strpos($accSv, 'Samtycke (“Ja, kontakta mig”)') !== false && strpos($accSv, 'aldrig') !== false, $accSv);

$wpml = null;
WPCF7_ContactForm::$cur = new WPCF7_ContactForm(71, 'sv_SE');
check('no WPML → form locale decides language', strpos(apply_filters('wpcf7_form_additional_atts', [])['tooldescription'], 'Skickar') === 0);

$esc = GOMO_API_WebMCP::annotate_fields('<input type="text" name="x" placeholder="A &quot;quoted&quot; &amp; &lt;b&gt;">', 'en');
check('descriptions are HTML-escaped', strpos($esc, 'toolparamdescription="A &quot;quoted&quot; &amp; &lt;b&gt;"') !== false, $esc);

// ── Switch off ──
$options['gomo_api_webmcp_forms'] = '0';
new_page();
[$a, $h] = render(71, 'sv', $byId[71]['elements']);
check('setting off → forms untouched', $a === [] && $h === $byId[71]['elements']);
unset($options['gomo_api_webmcp_forms']);

// ── Origin-trial token ──
$meta = function () { new_page(); ob_start(); foreach ($GLOBALS['actions']['wp_head'] as [$cb]) { $cb(); } return ob_get_clean(); };
check('no token → no <meta>', $meta() === '');
$options['gomo_api_webmcp_token'] = "  AbC+/12==\"><script>x</script>\n";
check('token printed, cleaned to base64 characters', $meta() === "<meta http-equiv=\"origin-trial\" content=\"AbC+/12==scriptx/script\">\n", $meta());
check('wp_head priority 0 (before other head output)', $actions['wp_head'][0][1] === 0);
define('GOMO_WEBMCP_ORIGIN_TRIAL', 'FromConfig==');
check('wp-config constant overrides the setting', strpos($meta(), 'content="FromConfig=="') !== false);

foreach (['contact', 'quote', 'download', 'job', 'form'] as $p) {
    foreach (['en', 'sv'] as $l) {
        [$tn, $td] = GOMO_API_WebMCP::describe($p, $l, '');
        if (!preg_match('~^[a-z_]+$~', $tn) || strlen($td) < 40 || strpos($td, $l === 'sv' ? 'skickar det själv' : 'sends it themselves') === false) {
            check("describe($p, $l)", false, "$tn: $td");
        }
    }
}
check('describe(): every purpose × language has a name and the visitor-sends note', true);

echo "\n" . ($n - $fail) . "/$n passed\n";
exit($fail ? 1 : 0);
