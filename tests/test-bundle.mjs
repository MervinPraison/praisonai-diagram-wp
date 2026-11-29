import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const engineCode = readFileSync(resolve(root, 'assets/js/aidiagram.min.js'), 'utf8');

// Execute the self-hosted IIFE bundle inside an isolated VM context
const defined = new Map();
const sandbox = {
  console,
  URL,
  HTMLElement: class {},
  customElements: {
    get: (name) => defined.get(name),
    define: (name, ctor) => defined.set(name, ctor),
  },
};
sandbox.window = sandbox;
sandbox.globalThis = sandbox;
vm.runInNewContext(engineCode, sandbox);

const api = sandbox.PraisonaiDiagram;
assert.ok(api, 'window.PraisonaiDiagram global is exposed');

// 1. Custom elements registered
assert.ok(defined.has('praisonai-diagram'), '<praisonai-diagram> registered');
assert.ok(defined.has('ai-diagram'), '<ai-diagram> registered');
assert.ok(defined.has('praisonai-visual'), '<praisonai-visual> registered');

// 2. All 8 built-in layouts registered
const layouts = api.listLayouts();
for (const name of ['flow', 'fan', 'loop', 'stack', 'timeline', 'map', 'graph', 'sequence']) {
  assert.ok(layouts.includes(name), `layout "${name}" registered`);
}

// 3. Mermaid flowchart with subgraph + ampersand inside node label
const mmd = api.parseVisualSpec(`graph LR
  subgraph "Windows Setup Flow"
    A[Python Install] --> B[Network & Firewall]
    B --> C[Agent Ready]
  end`);
assert.equal(mmd.ok, true);
assert.equal(mmd.spec.nodes.find((n) => n.id === 'B')?.title, 'Network & Firewall');

// 4. Unsupported Mermaid fails closed
const gantt = api.parseVisualSpec('gantt\n  title Demo\n  section S\n  Task :a1, 2026-01-01, 3d');
assert.equal(gantt.ok, false);
assert.equal(gantt.fallback, 'mermaid');

// 5. XSS safeHref blocks javascript: URIs
assert.equal(api.safeHref('javascript:alert(1)'), undefined);
assert.equal(api.safeHref('https://diagram.praison.ai'), 'https://diagram.praison.ai');

console.log('JS bundle tests passed (all 8 layouts, Mermaid & fix, fail-closed, XSS safeHref)');
