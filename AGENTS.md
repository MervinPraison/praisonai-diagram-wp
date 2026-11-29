# AGENTS.md — PraisonAI Diagram WordPress Plugin

- Plugin slug & text domain: `praisonai-diagram`
- PHP prefix: `praisonai_diagram_` / `PraisonAI_Diagram_`
- License: `GPL-3.0-or-later` (compatible with bundled Apache-2.0 `aidiagram-js`)
- WP.org Guideline 10: `attribution` MUST default to `false` (opt-in only).
- WP.org Guideline 8: Zero external CDNs; all JS/CSS is self-hosted.
- Build assets: `npm run build` (rebuilds `assets/js/aidiagram.min.js` and `blocks/diagram/build/`).
- Lint PHP: `find . -maxdepth 2 -name '*.php' -exec php -l {} +`
- Verify WP.org compliance: `wp --path=~/Sites/localhost/wordpress plugin check praisonai-diagram`
