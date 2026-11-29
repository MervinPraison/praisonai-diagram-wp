#!/usr/bin/env node
import { build } from 'esbuild';
import { existsSync, copyFileSync, mkdirSync } from 'node:fs';
import { resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const localEntry = resolve(root, '../praisonai-diagram/web/src/index.js');
const npmEntry = resolve(root, 'node_modules/aidiagram-js/src/index.js');
const entry = existsSync(localEntry) ? localEntry : npmEntry;

if (!existsSync(entry)) {
  console.error('Could not find aidiagram-js source entry at', localEntry, 'or', npmEntry);
  process.exit(1);
}

const outDir = resolve(root, 'assets/js');
mkdirSync(outDir, { recursive: true });

const footer = 'if(typeof PraisonaiDiagram!=="undefined"){PraisonaiDiagram.registerBuiltinLayouts();PraisonaiDiagram.defineDiagramElements();}';

await build({
  entryPoints: [entry],
  bundle: true,
  format: 'iife',
  globalName: 'PraisonaiDiagram',
  minify: true,
  target: ['es2020'],
  footer: { js: footer },
  outfile: resolve(outDir, 'aidiagram.min.js'),
});

// Also copy upstream Apache-2.0 license notice for WordPress.org compliance
const licenseSrc = resolve(dirname(entry), '../../LICENSE');
if (existsSync(licenseSrc)) {
  copyFileSync(licenseSrc, resolve(outDir, 'LICENSE-AIDIAGRAM.txt'));
}

console.log('Built assets/js/aidiagram.min.js from', entry);
