=== PraisonAI Diagram ===
Contributors: mervinpraison
Donate link: https://mer.vin/
Tags: mermaid, diagram, flowchart, sequence-diagram, block
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Interactive, self-hosted animated diagrams for WordPress. Turn Mermaid flowcharts, sequence diagrams, and YAML specs into interactive walkthroughs.

== Description ==

**PraisonAI Diagram** brings lightweight, zero-CDN, interactive animated diagrams directly to WordPress.

Write standard **Mermaid** (`flowchart`, `graph`, `sequenceDiagram`) or structured **YAML** diagram specs and give readers interactive Play/Step walkthroughs, zoom controls, click-to-inspect node details, SVG/PNG export, and automatic light/dark theme syncing.

= Key Features =

* **100% Self-Hosted & Lightweight (~80 KB):** Zero external CDN requests, zero third-party tracking, and full offline reliability.
* **Native Gutenberg Block (`PraisonAI Diagram`):** Live split/preview editing right inside the Block Editor with starter templates and InspectorControls.
* **Shortcode Support:** Use `[praisonai_diagram]` (or `[aidiagram]`) anywhere shortcodes are supported, with automatic protection against WordPress smart-quote and arrow mangling.
* **Automatic Code-Block Upgrade:** Optionally upgrade `<pre><code class="language-mermaid">` and `language-diagram` blocks automatically. Unsupported Mermaid syntax fails closed and stays untouched.
* **8 Built-in Layout Engines:** Flowchart/Graph, Sequence Diagram, Pipeline Flow, Feedback Loop, Fan-out, Layered Stack, Timeline, and Architecture Map.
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

No. The entire rendering engine (~80 KB minified) is bundled locally inside the plugin and makes zero external network requests.

= What happens if I write unsupported Mermaid syntax (such as Gantt or ER diagrams)? =

The plugin fails closed. When auto-upgrading code blocks or pre-rendered Mermaid SVGs, unsupported Mermaid syntax is left completely untouched so nothing breaks.

= Does it add a "Powered by" link to my site? =

No. The footer attribution link is disabled by default. You can optionally enable it under **Settings → PraisonAI Diagram**.

= Can I use this with custom themes or virtual docs routes? =

Yes. Return `true` from the `praisonai_diagram_should_enqueue` filter to load assets on custom routes, and configure your theme's dark-mode CSS selector in Settings.

== Screenshots ==

1. Live interactive preview inside the WordPress Gutenberg Block Editor.
2. Interactive flowchart and sequence diagrams with Play/Step walkthroughs, zoom, and SVG/PNG export.
3. Settings page for default theme, accent, frame style, and code-block auto-upgrade.

== Changelog ==

= 1.0.0 =
* Initial release with native Gutenberg block (`praisonai/diagram`), `[praisonai_diagram]` / `[aidiagram]` shortcode, automatic code-block upgrade, Settings page, and self-hosted `aidiagram-js` engine.

== Upgrade Notice ==

= 1.0.0 =
Initial release of PraisonAI Diagram.
