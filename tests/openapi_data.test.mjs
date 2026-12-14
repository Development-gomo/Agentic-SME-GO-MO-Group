// Validates every bundled data file (gomo-api/data and the MCP server's copies) against its response schema in
// gomo-api/openapi.json, so the published contract and the data cannot drift apart.
// OpenAPI 3.0 `nullable` is translated to a JSON Schema type union. Run: node --test tests/openapi_data.test.mjs
import { test } from "node:test";
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { createRequire } from "node:module";
const require = createRequire(new URL("../gomo-mcp/package.json", import.meta.url));
const Ajv = require("ajv").default;
const addFormats = require("ajv-formats");
const read = path => JSON.parse(readFileSync(new URL(path, import.meta.url), "utf8"));
const api = read("../gomo-api/openapi.json");

function toJsonSchema(s) {
  if (Array.isArray(s)) return s.map(toJsonSchema);
  if (!s || typeof s !== "object") return s;
  const out = {};
  for (const [k, v] of Object.entries(s)) {
    if (["nullable", "example", "examples", "xml", "discriminator"].includes(k)) continue;
    out[k] = k === "$ref" ? v.replace("#/components/schemas/", "#/definitions/") : toJsonSchema(v);
  }
  if (s.nullable) {
    if (out.$ref) return { anyOf: [{ $ref: out.$ref }, { type: "null" }] };
    if (out.type) out.type = [].concat(out.type, "null");
    if (out.enum && !out.enum.includes(null)) out.enum = [...out.enum, null];
  }
  return out;
}
const definitions = toJsonSchema(api.components.schemas);
const ajv = new Ajv({ strict: false, allErrors: true });
addFormats(ajv);
const RESPONSES = { company: "CompanyResponse", services: "ServicesResponse", "case-studies": "CaseStudiesResponse",
  team: "TeamResponse", offices: "OfficesResponse", insights: "InsightsResponse", events: "EventsResponse",
  careers: "CareersResponse", pages: "PagesResponse" };

for (const [file, schema] of Object.entries(RESPONSES)) {
  const validate = ajv.compile({ definitions, $ref: `#/definitions/${schema}` });
  for (const dir of ["../gomo-api/data", "../gomo-mcp/data"]) {
    test(`${dir.slice(3)}/${file}.json matches ${schema}`, () => {
      const ok = validate(read(`${dir}/${file}.json`));
      const errors = (validate.errors || []).slice(0, 5).map(e => `${e.instancePath} ${e.message}`);
      assert.equal(ok, true, errors.join("; "));
    });
  }
}
