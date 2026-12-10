=== PraisonAI Diagram ===
Contributors: mervinpraison
Donate link: https://mer.vin/
Tags: mermaid, diagram, flowchart, sequence-diagram, block
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.8
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Interactive, self-hosted animated diagrams for WordPress. Turn all 24 Mermaid diagram types and YAML specs into interactive walkthroughs.

== Description ==

**PraisonAI Diagram** brings lightweight, zero-CDN, interactive animated diagrams directly to WordPress.

Write any of the **24 standard Mermaid diagram types** (`flowchart`, `sequenceDiagram`, `classDiagram`, `stateDiagram-v2`, `erDiagram`, `gantt`, `pie`, `xychart-beta`, `quadrantChart`, `mindmap`, `timeline`, `gitGraph`, `journey`, `kanban`, `packet-beta`, `radar-beta`, `treemap-beta`, `sankey-beta`, `venn-beta`, `block-beta`, `architecture-beta`, `C4Context`, `requirementDiagram`, `zenuml`) or structured **YAML** diagram specs and give readers interactive Play/Step walkthroughs, zoom controls, click-to-inspect node details, SVG/PNG export, and automatic light/dark theme syncing.

= Key Features =

* **100% Self-Hosted & Lightweight (~45 KB gzipped):** Zero external CDN requests, zero third-party tracking, and full offline reliability.
* **Native Gutenberg Block (`PraisonAI Diagram`):** Live split/preview editing right inside the Block Editor with starter templates and InspectorControls.
* **Shortcode Support:** Use `[praisonai_diagram]` (or `[aidiagram]`) anywhere shortcodes are supported, with automatic protection against WordPress smart-quote and arrow mangling.
* **Automatic Code-Block & MerPress Upgrade:** Optionally upgrade `<pre><code class="language-mermaid">`, `language-diagram`, and MerPress (`wp-block-merpress-mermaidjs`) blocks automatically, with a 1-click Classic Mermaid toggle. Malformed or opted-out diagrams fail closed and stay untouched.
* **24 Built-in Layout Engines:** Flowchart/Graph (LR/RL/TB/TD/BT), Sequence (with alt/opt/loop/par/rect frames), Class, ER, State, Gantt, Pie, XY Chart, Quadrant, Radar, Treemap, Sankey, Venn, Mindmap, GitGraph, User Journey, Kanban, Packet, Block, Timeline, Pipeline Flow, Feedback Loop, Fan-out, Layered Stack, and Architecture Map.
* **Shadow DOM Isolation:** Zero CSS leakage into or out of your WordPress theme.
* **Conditional Asset Loading:** Enqueues 0 bytes on pages without diagrams.
* **Theme & Frame Controls:** Choose Light, Dark, or Auto (live `MutationObserver` + OS preference), 4 accent presets (`amber`, `indigo`, `teal`, `rose`), and 3 frame styles (`card`, `minimal`, `none`).

= Source Code & Build Instructions =

This plugin bundles a minified build of the open-source `aidiagram-js` engine (`assets/js/aidiagram.min.js`, Apache-2.0) and a compiled Gutenberg block (`blocks/diagram/build/`). Full unminified source code and reproducible build scripts are available at:

* WordPress Plugin Source: https://github.com/MervinPraison/praisonai-diagram-wp
* Diagram Engine Source (`aidiagram-js`): https://github.com/MervinPraison/praisonai-diagram

Run `npm install && npm run build` in the plugin repository to rebuild both `assets/js/aidiagram.min.js` and `blocks/diagram/build/`.

== Installation ==

1. Upload the `praisonai-diagram` folder to `/wp-content/plugins/` or install via **Plugins → Add New**.
2. Activate **PraisonAI Diagram**.
3. Configure defaults under **Settings → PraisonAI Diagram**.
4. Insert the **PraisonAI Diagram** block in the Block Editor, or use `[praisonai_diagram]` in any post or page.

== Frequently Asked Questions ==

= Does this plugin load scripts from external CDNs? =

No. The entire rendering engine (~45 KB gzipped) is bundled locally inside the plugin and makes zero external network requests.

= What happens if I write malformed or opted-out Mermaid syntax? =

The plugin fails closed. When auto-upgrading code blocks or MerPress diagrams, opted-out (`%% diagram: off`) or malformed Mermaid syntax is left completely untouched so nothing breaks.

= Does it add a "Powered by" link to my site? =

No. The footer attribution link is disabled by default. You can optionally enable it under **Settings → PraisonAI Diagram**.

= Can I use this with custom themes or virtual docs routes? =

Yes. Return `true` from the `praisonai_diagram_should_enqueue` filter to load assets on custom routes, and configure your theme's dark-mode CSS selector in Settings.

== Screenshots ==

1. Live interactive preview inside the WordPress Gutenberg Block Editor.
2. Interactive flowchart and sequence diagrams with Play/Step walkthroughs, zoom, and SVG/PNG export.
3. Settings page for default theme, accent, frame style, and code-block auto-upgrade.

== Changelog ==

= 1.1.8 =
* Tested and verified full compatibility with WordPress 7.2 and PHP 7.4–8.5.
* Hardened WordPress.org packaging (`.distignore` parity), CI/CD pipelines, and static analysis cleanliness (0 Plugin Check errors/warnings).

= 1.1.7 =
* Upgraded bundled PraisonAI Diagram runtime to v0.2.5: routes forward blocked TB skip-edges (e.g. Smart Strategy Flow decision branches) along clean nested zero-crossing outer lanes and expands subgraph box width to fit uppercase header titles without overflow.

= 1.1.6 =
* Upgraded bundled PraisonAI Diagram runtime to v0.2.4: fixes ER diagram crow's-foot cardinality & spacing, HTML & Mermaid #-entity decoding, <br/> & inline HTML cleanup on edge/sequence/subgraph labels, Markdown strings & FontAwesome prefixes, YAML frontmatter, v11 syntax parity (architecture-beta, requirementDiagram, venn-beta, stateDiagram-v2, ZenUML, mindmap), and wide flat LR canvas width clipping.

= 1.1.5 =
* Upgraded bundled `aidiagram-js` engine to v0.2.3: unescapes Mermaid Markdown backslash punctuation escapes (`1\. Embed` → `1. Embed`, `\"`, `\(`, `\)`, `\\`) in node, edge, and subgraph labels.

= 1.1.4 =
* Upgraded bundled `aidiagram-js` engine to v0.2.2 with Mermaid-style bowed curves for paired opposite-direction labeled edges (e.g. `User ⇄ Messaging App ⇄ Your Bot ⇄ AI Agent`), label-aware spacing, and a cubic-Bezier collision-free edge-label placement resolver.

= 1.1.3 =
* Upgraded bundled `aidiagram-js` engine to v0.2.1 with a recursive compound-subgraph layout engine eliminating overlapping sibling subgraphs across complex flowcharts.
* Added native subgraph-ID edge endpoints (`Input --> AgentTeam --> Output`, forward-ref `Start --> Agent1`, subgraph-to-subgraph edges) so Mermaid subgraphs no longer spawn phantom duplicate nodes.
* Added per-subgraph `direction TB|LR|RL|BT` support (plus Mermaid's default-TB rule for isolated subgraphs), nested subgraph containment, transparent subgraphs (`classDef transparent fill:none,stroke:none`), Mermaid node shapes (`([pill])`, `{diamond}`, `[(cylinder)]`, `((circle))`), and clean parallel opposite-direction return-edge routing.

= 1.1.2 =
* Fixed animation flow direction bugs across `.back` dashed edges, right-to-left sequence messages, `map` right connectors, and Blink/Chromium dynamic Shadow DOM `<animateMotion>` packet starts.
* Added full YAML & Mermaid arrow/direction parity: `LR`/`RL`/`TB`/`TD`/`BT` on `flow`, `arrow: forward|reverse|both|none`, `animate`, reverse Mermaid arrows (`<--`, `<---`, `<-.-`, `<==`, `<<-`, `<<--`), and bidirectional/undirected handling across all directional layouts.

= 1.1.1 =
* Fixed real-world Mermaid edge cases: multiline labels, dotted inline arrows (`-.label.->`, `-.label.-`), double-dash pipes (`--|label|-->`), edge-less grouped subgraphs, concentric nested stacks, Mermaid v11 `@{}` shapes, sequence participants named `Loop` / with spaces / `classDef` / `<<->>`, keyed radar curves, v11 ER cardinality words, quoted requirements, and ZenUML return calls.

= 1.1.0 =
* Upgraded bundled `aidiagram-js` engine to v0.2.0 with full support for all 24 Mermaid diagram types (adding Class, ER, State, Gantt, Pie, XY Chart, Quadrant, Radar, Treemap, Sankey, Venn, Mindmap, Timeline, GitGraph, User Journey, Kanban, Packet, Block, Architecture, C4, Requirement, and ZenUML).
* Upgraded Flowchart engine to support `BT` and `RL` directions, up to 28 nodes, nested subgraphs, `linkStyle`, `click` hrefs, and apostrophes/ampersands inside node labels.
* Upgraded Sequence engine to support up to 10 actors and `alt`/`else`/`opt`/`loop`/`par`/`critical`/`break`/`rect` frames.
* Added progressive upgrade for MerPress (`wp-block-merpress-mermaidjs`) blocks with a 1-click Classic Mermaid toggle.

= 1.0.0 =
* Initial release with native Gutenberg block (`praisonai/diagram`), `[praisonai_diagram]` / `[aidiagram]` shortcode, automatic code-block upgrade, Settings page, and self-hosted `aidiagram-js` engine.

== Upgrade Notice ==

= 1.1.8 =
WordPress 7.2 compatibility, cleaner packaging, and release workflow hardening.

= 1.0.0 =
Initial release of PraisonAI Diagram.
