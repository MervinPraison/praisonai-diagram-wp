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

// 2. All 24 built-in layouts registered
const layouts = api.listLayouts();
for (const name of [
  'block', 'class', 'er', 'fan', 'flow', 'gantt', 'gitgraph', 'graph',
  'journey', 'kanban', 'loop', 'map', 'mindmap', 'packet', 'pie', 'quadrant',
  'radar', 'sankey', 'sequence', 'stack', 'timeline', 'treemap', 'venn', 'xychart',
]) {
  assert.ok(layouts.includes(name), `layout "${name}" registered`);
}

// 3. Mermaid flowchart with subgraph + ampersand inside node label + new diagram types
const mmd = api.parseVisualSpec(`graph LR
  subgraph "Windows Setup Flow"
    A[Python Install] --> B[Network & Firewall]
    B --> C[Agent Ready]
  end`);
assert.equal(mmd.ok, true);
assert.equal(mmd.spec.nodes.find((n) => n.id === 'B')?.title, 'Network & Firewall');

const gantt = api.parseVisualSpec('gantt\n  title Demo\n  section S\n  Task :a1, 2026-01-01, 3d');
assert.equal(gantt.ok, true);
assert.equal(gantt.spec.type, 'gantt');

const pie = api.parseVisualSpec('pie title Traffic\n  "Docs" : 60\n  "Blog" : 40');
assert.equal(pie.ok, true);
assert.equal(pie.spec.type, 'pie');

// 4. Opt-out and malformed/truncated Mermaid fail closed
const optOut = api.parseVisualSpec('%% diagram: off\nflowchart LR\n  A --> B');
assert.equal(optOut.ok, false);
assert.equal(optOut.fallback, 'mermaid');
const truncated = api.parseVisualSpec('flowchart LR\n  A -->');
assert.equal(truncated.ok, false);
assert.equal(truncated.fallback, 'mermaid');

// 5. XSS safeHref blocks javascript: URIs
assert.equal(api.safeHref('javascript:alert(1)'), undefined);
assert.equal(api.safeHref('https://diagram.praison.ai'), 'https://diagram.praison.ai');

console.log('JS bundle tests passed (all 24 layouts, Mermaid & fix, gantt/pie, fail-closed, XSS safeHref)');
