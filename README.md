# PraisonAI Diagram for WordPress

Interactive, self-hosted (zero-CDN) animated diagrams for WordPress powered by [`aidiagram-js`](https://github.com/MervinPraison/PraisonAI-Diagram) — supporting all **24 official Mermaid diagram types**, recursive compound subgraphs, YAML frontmatter, HTML & Mermaid `#`-entities, and 24 native YAML/JSON layouts.

## Features

- **Native Gutenberg Block (`praisonai/diagram`)** with live Split/Preview/Code editor, starter templates, and InspectorControls
- **Shortcode (`[praisonai_diagram]` / `[aidiagram]`)** shielded from `wptexturize` and `wpautop`
- **Progressive Code-Block Auto-Upgrade** for `language-mermaid`, `language-diagram`, `language-visual`, and `figure.praison-git-diagram` (with fail-closed fallback and Classic Mermaid toggle)
- **Settings Page** (`Settings → PraisonAI Diagram`) for default theme, accent, frame (`card` / `minimal` / `none`), dark-mode CSS selector, auto-upgrade toggle, and opt-in footer attribution
- **Zero-Overhead Loading:** Enqueues assets only on pages containing diagrams (extensible via `praisonai_diagram_should_enqueue` filter)

## Development & Build

```bash
npm install
npm run build
```

See [BUILD.md](BUILD.md) for reproducible build details for WordPress.org Plugin Review.

## License

GPL-3.0-or-later. Bundles [`aidiagram-js`](https://github.com/MervinPraison/praisonai-diagram) (Apache-2.0, GPLv3-compatible).
