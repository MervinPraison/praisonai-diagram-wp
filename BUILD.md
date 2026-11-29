# Reproducible Build Instructions

This plugin ships two compiled JavaScript assets:

1. `assets/js/aidiagram.min.js` — bundled from [`aidiagram-js`](https://github.com/MervinPraison/praisonai-diagram) (`web/src/index.js`) via `esbuild` (`scripts/build-engine.mjs`).
2. `blocks/diagram/build/` — compiled from `blocks/diagram/src/` via `@wordpress/scripts` (`wp-scripts build`).

## Prerequisites

- Node.js 20+ and npm 10+

## Rebuild Steps

```bash
npm install
npm run build
```

`npm run build` runs:
- `npm run build:engine` (`node scripts/build-engine.mjs`)
- `npm run build:block` (`wp-scripts build blocks/diagram/src/index.js --output-path=blocks/diagram/build`)
