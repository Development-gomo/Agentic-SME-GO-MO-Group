<?php
/**
 * WebMCP (Web Model Context Protocol) support for the public site.
 *
 * - Prints the Chrome WebMCP origin-trial token on every page, so Chrome exposes document.modelContext.
 * - Turns every Contact Form 7 form into a declarative WebMCP tool: `toolname` and `tooldescription` on the
 *   <form>, `toolparamdescription` on each field. The site's forms have no <label>s, only placeholders, so
 *   without this every field would be an undescribed parameter.
 * - CF7 marks required fields with aria-required only; Chrome builds the tool schema's "required" list from the
 *   HTML `required` attribute, so that attribute is added too. Every CF7 form has `novalidate`, so the browser
 *   still doesn't block submission: CF7 keeps doing the validation.
 * - Never adds `toolautosubmit`: an agent only fills a form in and the visitor still clicks Send, matching
 *   the consent rule of the /agent/v1/contact.json endpoint.
 * - Consent checkboxes (CF7 [acceptance]) are cleared after an agent fills a form (WebMCP `toolactivated`
 *   event), so only the visitor can tick them. The script is excluded from WP Rocket's delayed JavaScript.
 *
 * Spec: https://developer.chrome.com/docs/ai/webmcp/declarative-api
 */

if (!defined('ABSPATH')) {
    exit;
}

final class GOMO_API_WebMCP
{
    /** Contact Form 7 form ID → purpose. Unknown forms get 'form'. Override with the gomo_api_webmcp_form_purpose filter. */
    public const FORM_PURPOSES = [
        // General contact (footer form on most pages, contact pages)
        71 => 'contact', 36269 => 'contact', 37317 => 'contact', 2234 => 'contact',
        // Quote / audit / pilot requests on service pages
        48793 => 'quote', 48992 => 'quote', 50574 => 'quote', 50587 => 'quote', 51612 => 'quote',
        51847 => 'quote', 52014 => 'quote', 52301 => 'quote', 52529 => 'quote', 52542 => 'quote', 52575 => 'quote',
        // Gated downloads (playbook, seminar document, white paper)
        35995 => 'download', 50336 => 'download', 50987 => 'download', 51093 => 'download', 51106 => 'download', 51107 => 'download',
        // Job applications
        2315 => 'job', 37137 => 'job',
    ];

    /**
     * Field names whose placeholder is missing or unhelpful. The careers form's drag-and-drop CV upload has no
     * name attribute (only data-name), so it is not a tool parameter and is left as it is.
     */
    private const FIELD_DESCRIPTIONS = [
        'country' => ['en' => 'Country the business is based in', 'sv' => 'Land där företaget finns'],
    ];

    /** Honeypot (spam trap) fields: must stay empty, or the message is rejected as spam. */
    private const HONEYPOT_NAMES = ['wpcf7_hp_field'];

    /** @var array<string,int> toolnames already used on this page */
    private $used = [];

    /** @var bool a consent checkbox was rendered on this page */
    private static $consent_rendered = false;

    public static function init(): void
    {
        $self = new self();
        add_action('wp_head', [$self, 'origin_trial_meta'], 0);
        add_filter('wpcf7_form_additional_atts', [$self, 'form_atts']);
        // Late priority: the site's honeypot wrapper is added through this same filter and must be described too.
        add_filter('wpcf7_form_elements', [$self, 'field_atts'], 99);
        add_action('wp_footer', [$self, 'consent_script'], 99);
    }

    // ── Origin trial ────────────────────────────────────────────────────────

    /** The token from wp-config (GOMO_WEBMCP_ORIGIN_TRIAL) or the settings page, reduced to base64 characters. */
    public static function token(): string
    {
        $raw = defined('GOMO_WEBMCP_ORIGIN_TRIAL') ? (string) GOMO_WEBMCP_ORIGIN_TRIAL : (string) get_option('gomo_api_webmcp_token', '');
        return self::clean_token($raw);
    }

    public static function clean_token(string $raw): string
    {
        return (string) preg_replace('~[^A-Za-z0-9+/=]~', '', $raw);
    }

    public function origin_trial_meta(): void
    {
        $token = self::token();
        if ($token !== '' && !is_admin()) {
            echo '<meta http-equiv="origin-trial" content="' . self::attr($token) . "\">\n";
        }
    }

    // ── Contact Form 7 ──────────────────────────────────────────────────────

    public static function forms_enabled(): bool
    {
        return get_option('gomo_api_webmcp_forms', '1') === '1';
    }

    /** Filter wpcf7_form_additional_atts: CF7 keeps its own attributes, so these only add. */
    public function form_atts($atts)
    {
        $atts = (array) $atts;
        if (!self::forms_enabled()) {
            return $atts;
        }
        $form = class_exists('WPCF7_ContactForm') ? WPCF7_ContactForm::get_current() : null;
        $id = $form ? (int) $form->id() : 0;
        $purpose = (string) apply_filters('gomo_api_webmcp_form_purpose', self::FORM_PURPOSES[$id] ?? 'form', $id);
        [$name, $description] = self::describe($purpose, $this->lang($form), $this->subject($purpose));
        $atts['toolname'] = $this->unique($name);
        $atts['tooldescription'] = $description;
        return $atts;
    }

    /**
     * Filter wpcf7_form_elements: adds toolparamdescription (and required) to each named field, and an
     * accessible name to dropdowns that have none. The accessible names are an accessibility fix, so they are
     * added even when the WebMCP labels are switched off.
     */
    public function field_atts($html)
    {
        if (!is_string($html)) {
            return $html;
        }
        $form = class_exists('WPCF7_ContactForm') ? WPCF7_ContactForm::get_current() : null;
        return self::annotate_fields($html, $this->lang($form), self::forms_enabled());
    }

    /**
     * [toolname, tooldescription] for a form purpose. $subject is the page's topic (its title), or ''.
     * @return array{0:string,1:string}
     */
    public static function describe(string $purpose, string $lang, string $subject): array
    {
        $sv = $lang === 'sv';
        $about = $subject !== '' ? ($sv ? " Sidans ämne: $subject." : " Page topic: $subject.") : '';
        $review = $sv
            ? ' Fyll i fälten; besökaren granskar formuläret och skickar det själv.'
            : ' Fill in the fields; the visitor reviews the form and sends it themselves.';
        switch ($purpose) {
            case 'contact':
                return ['contact_gomo_group', ($sv
                    ? 'Skickar ett meddelande till GO MO Group, en B2B-byrå för marknadsföring, AI och webb, via kontaktformuläret.'
                    : 'Sends a message to GO MO Group, a B2B marketing, AI and web agency, through its contact form.') . $review];
            case 'quote':
                return ['request_quote', ($sv
                    ? 'Begär en offert, analys eller ett samtal från GO MO Group om tjänsten på den här sidan.'
                    : 'Requests a quote, audit or call from GO MO Group about the service on this page.') . $about . $review];
            case 'download':
                return ['request_download', ($sv
                    ? 'Beställer det kostnadsfria materialet på den här sidan; GO MO Group skickar det till angiven e-postadress.'
                    : 'Requests the free resource offered on this page; GO MO Group sends it to the email address given.') . $about . $review];
            case 'job':
                return ['apply_for_job', ($sv
                    ? 'Skickar en jobbansökan till GO MO Group för tjänsten på den här sidan. Ett CV måste bifogas av besökaren.'
                    : 'Submits a job application to GO MO Group for the role on this page. The visitor must attach a CV.') . $about . $review];
            default:
                return ['submit_form', ($sv
                    ? 'Skickar formuläret på den här sidan till GO MO Group.'
                    : 'Submits the form on this page to GO MO Group.') . $about . $review];
        }
    }

    /**
     * Adds toolparamdescription to every named input, textarea and select that lacks one ($webmcp), and
     * aria-label to every named select without an accessible name (always).
     */
    public static function annotate_fields(string $html, string $lang, bool $webmcp = true): string
    {
        $sv = $lang === 'sv';
        if (!$webmcp) {
            return self::name_selects($html, $sv);
        }
        // Consent checkboxes (CF7 [acceptance]): their text sits in the label next to the input.
        $consent = [];
        if (preg_match('~<input\b[^>]*\bname="acceptance-~i', $html)) {
            self::$consent_rendered = true;
        }
        if (preg_match_all('~<input\b[^>]*\bname="(acceptance-[^"]*)"[^>]*>\s*<span class="wpcf7-list-item-label">(.*?)</span>~is', $html, $cm, PREG_SET_ORDER)) {
            foreach ($cm as $c) {
                $consent[$c[1]] = trim((string) preg_replace('~\s+~u', ' ', html_entity_decode(strip_tags($c[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            }
        }
        $html = self::name_selects($html, $sv);
        // <select> first, so its options are available for the description.
        $html = (string) preg_replace_callback('~<select\b([^>]*)>(.*?)</select>~is', static function (array $m) use ($sv) {
            $desc = self::field_description($m[1], $sv, self::first_option($m[2]));
            return '<select' . self::added_atts($m[1], $desc) . $m[1] . '>' . $m[2] . '</select>';
        }, $html);
        return (string) preg_replace_callback('~<(input|textarea)\b([^>]*)>~i', static function (array $m) use ($sv, $consent) {
            $type = strtolower(self::get_attr($m[2], 'type') ?? ($m[1] === 'textarea' ? 'textarea' : 'text'));
            if (in_array($type, ['hidden', 'submit', 'button', 'reset', 'image'], true)) {
                return $m[0];
            }
            $desc = self::field_description($m[2], $sv, null, $consent);
            return '<' . $m[1] . self::added_atts($m[2], $desc) . $m[2] . '>';
        }, $html);
    }

    /**
     * Gives a named <select> an aria-label when it has no accessible name. The site's fields sit in empty
     * <label>s; text fields fall back to their placeholder, but a select has none, so Lighthouse's "Accessibility
     * tree is not well-formed" fails with "Select element must have an accessible name". The label is the same
     * text as the WebMCP description, without "(required)" (aria-required already says that).
     */
    public static function name_selects(string $html, bool $sv): string
    {
        return (string) preg_replace_callback('~<select\b([^>]*)>(.*?)</select>~is', static function (array $m) use ($sv, $html) {
            $attrs = $m[1];
            if (self::get_attr($attrs, 'aria-label') !== null || self::get_attr($attrs, 'aria-labelledby') !== null
                || self::get_attr($attrs, 'title') !== null) {
                return $m[0];
            }
            $id = self::get_attr($attrs, 'id');
            if ($id !== null && $id !== '' && preg_match('~<label\b[^>]*\bfor=["\']' . preg_quote($id, '~') . '["\']~i', $html)) {
                return $m[0];
            }
            $name = self::field_text($attrs, $sv, self::first_option($m[2]));
            return $name === null ? $m[0] : '<select aria-label="' . self::attr($name) . '"' . $attrs . '>' . $m[2] . '</select>';
        }, $html);
    }

    /** ' toolparamdescription="…"' and ' required' (for a named aria-required field without it), or ''. */
    private static function added_atts(string $attrs, ?string $desc): string
    {
        $out = $desc === null ? '' : ' toolparamdescription="' . self::attr($desc) . '"';
        $name = self::get_attr($attrs, 'name');
        if ($name !== null && $name !== '' && !in_array($name, self::HONEYPOT_NAMES, true)
            && strtolower((string) self::get_attr($attrs, 'aria-required')) === 'true' && self::get_attr($attrs, 'required') === null) {
            $out .= ' required';
        }
        return $out;
    }

    /**
     * Clears consent checkboxes in a form right after an agent fills it, so only the visitor can tick them. A tick
     * the visitor made themselves (a trusted click) is kept.
     * `nowprocket` keeps WP Rocket from delaying the script until the first click (an agent may never click), and
     * `data-cookieconsent="ignore"` keeps Cookiebot's auto-blocking from holding it.
     */
    public function consent_script(): void
    {
        if (!self::$consent_rendered || !self::forms_enabled()) {
            return;
        }
        // data-cookieconsent="ignore": the site's Cookiebot runs in auto-blocking mode; this script sets no cookies.
        echo "<script data-nowprocket data-cfasync=\"false\" data-cookieconsent=\"ignore\">/* nowprocket: GO MO WebMCP consent guard */\n" . self::consent_js() . "\n</script>\n";
    }

    public static function consent_js(): string
    {
        return <<<'JS'
(function () {
  var mc = document.modelContext;
  if (!mc || typeof mc.addEventListener !== 'function') return;
  var SEL = 'input[type="checkbox"][name^="acceptance-"]';
  // Remember ticks the visitor makes (trusted clicks, including via the label or the space key).
  document.addEventListener('click', function (e) {
    var t = e.target;
    if (e.isTrusted && t && t.matches && t.matches(SEL)) t.gomoVisitorTicked = t.checked;
  }, true);
  function clear(toolName) {
    var forms = document.querySelectorAll('form[toolname]');
    for (var i = 0; i < forms.length; i++) {
      if (forms[i].getAttribute('toolname') !== toolName) continue;
      var boxes = forms[i].querySelectorAll(SEL);
      for (var j = 0; j < boxes.length; j++) {
        if (boxes[j].checked && boxes[j].gomoVisitorTicked !== true) {
          boxes[j].checked = false;
          boxes[j].dispatchEvent(new Event('change', { bubbles: true }));
        }
      }
    }
  }
  mc.addEventListener('toolactivated', function (e) {
    clear(e.toolName);
    setTimeout(function () { clear(e.toolName); }, 0);
  });
})();
JS;
    }

    /**
     * null = leave the field alone (no name, already described, or nothing better than its <label>).
     * CF7 marks required fields with aria-required only, never the required attribute that Chrome reads into
     * the schema's "required" list, and the placeholder's "*" is trimmed off, so required fields say so here.
     */
    private static function field_description(string $attrs, bool $sv, ?string $first_option, array $consent = []): ?string
    {
        $name = self::get_attr($attrs, 'name');
        if ($name === null || $name === '' || self::get_attr($attrs, 'toolparamdescription') !== null) {
            return null;
        }
        $base = preg_replace('~\[\]$~', '', $name);
        if (in_array($base, self::HONEYPOT_NAMES, true)) {
            return $sv
                ? 'Spamfälla: lämna alltid tomt. Ett ifyllt värde gör att meddelandet stoppas som spam.'
                : 'Spam trap: always leave this empty. Any value makes the message be rejected as spam.';
        }
        if (strpos($base, 'acceptance-') === 0) {
            $what = $consent[$base] ?? '';
            return ($sv
                ? 'Samtycke' . ($what !== '' ? " (\u{201C}$what\u{201D})" : '') . '. Lämna tomt: sidan tar bort ett kryss som en agent sätter, så besökaren kryssar i själv om hen vill.'
                : 'Consent' . ($what !== '' ? " (\u{201C}$what\u{201D})" : '') . '. Leave unticked: the page clears a tick set by an agent, so the visitor ticks it themselves if they agree.');
        }
        $required = strtolower((string) self::get_attr($attrs, 'aria-required')) === 'true' || self::get_attr($attrs, 'required') !== null;
        $suffix = $required ? ($sv ? ' (obligatoriskt)' : ' (required)') : '';
        $text = self::field_text($attrs, $sv, $first_option);
        return $text === null ? null : $text . $suffix;
    }

    /** What a named field is for: a fixed text, its placeholder or a select's first option; null if nothing useful. */
    private static function field_text(string $attrs, bool $sv, ?string $first_option): ?string
    {
        $name = self::get_attr($attrs, 'name');
        if ($name === null || $name === '') {
            return null;
        }
        $base = preg_replace('~\[\]$~', '', $name);
        if (isset(self::FIELD_DESCRIPTIONS[$base])) {
            return self::FIELD_DESCRIPTIONS[$base][$sv ? 'sv' : 'en'];
        }
        $placeholder = self::get_attr($attrs, 'placeholder');
        $text = $placeholder !== null && trim($placeholder) !== '' ? $placeholder : (string) $first_option;
        $text = trim((string) preg_replace('~\s+~u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $text = trim((string) preg_replace('~^[\s*–—-]+|[\s*–—-]+$~u', '', $text));
        if ($text === '' || preg_match('~^(please choose an option|choose an option|välj ett alternativ)$~iu', $text)) {
            return null;
        }
        return $text;
    }

    private static function first_option(string $options_html): ?string
    {
        return preg_match('~<option\b[^>]*>(.*?)</option>~is', $options_html, $m) ? strip_tags($m[1]) : null;
    }

    /**
     * The value of attribute $name ('' for a bare attribute, null if absent). The attribute string is read one
     * attribute at a time, so text inside another attribute's value (placeholder="Answer required") never counts.
     */
    private static function get_attr(string $attrs, string $name): ?string
    {
        preg_match_all('~([^\s"\'>/=]+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+)))?~', $attrs, $all, PREG_SET_ORDER);
        foreach ($all as $a) {
            if (strtolower($a[1]) === strtolower($name)) {
                return html_entity_decode(($a[2] ?? '') . ($a[3] ?? '') . ($a[4] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }
        return null;
    }

    private static function attr(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    /** Page language: WPML's current language, else the form's locale, else the site locale. */
    private function lang($form): string
    {
        $wpml = apply_filters('wpml_current_language', null);
        if (is_string($wpml) && $wpml !== '') {
            return strtolower(substr($wpml, 0, 2)) === 'sv' ? 'sv' : 'en';
        }
        $locale = ($form && method_exists($form, 'locale')) ? (string) $form->locale() : '';
        if ($locale === '' && function_exists('determine_locale')) {
            $locale = (string) determine_locale();
        }
        return strtolower(substr($locale, 0, 2)) === 'sv' ? 'sv' : 'en';
    }

    /** The page's title as context for quote, download and job forms (not for the general contact form). */
    private function subject(string $purpose): string
    {
        if ($purpose === 'contact' || !function_exists('is_singular') || !is_singular() || (function_exists('is_front_page') && is_front_page())) {
            return '';
        }
        $id = (int) get_queried_object_id();
        if ($id <= 0 || !function_exists('get_the_title')) {
            return '';
        }
        $title = html_entity_decode(wp_strip_all_tags((string) get_the_title($id)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string) preg_replace('~\s+~u', ' ', $title));
    }

    /** toolnames must be unique on a page: a second form with the same purpose gets _2, and so on. */
    private function unique(string $name): string
    {
        $this->used[$name] = ($this->used[$name] ?? 0) + 1;
        return $this->used[$name] === 1 ? $name : $name . '_' . $this->used[$name];
    }
}
