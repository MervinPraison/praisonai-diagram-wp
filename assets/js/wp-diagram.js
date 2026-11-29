(function () {
	'use strict';

	var cfg = Object.assign(
		{
			theme: 'auto',
			accent: 'amber',
			frame: 'card',
			attribution: false,
			autoUpgrade: true,
			darkSelector: 'html[data-theme="dark"], html.dark, body.dark-mode, body.is-dark-theme',
		},
		window.praisonaiDiagramConfig || {}
	);

	function detectSiteTheme() {
		if (cfg.theme === 'dark' || cfg.theme === 'light') {
			return cfg.theme;
		}
		if (cfg.darkSelector) {
			try {
				if (document.querySelector(cfg.darkSelector)) {
					return 'dark';
				}
			} catch (e) {
				// Ignore invalid custom CSS selector and fall through to media query.
			}
		}
		if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
			return 'dark';
		}
		return 'light';
	}

	function syncThemeAll() {
		var mode = detectSiteTheme();
		var nodes = document.querySelectorAll('praisonai-diagram, ai-diagram, praisonai-visual');
		nodes.forEach(function (el) {
			if (el.getAttribute('data-theme-lock') === 'true') {
				return;
			}
			if (el.getAttribute('theme') !== mode) {
				el.setAttribute('theme', mode);
			}
		});
	}

	function createDiagramElement(source, mode) {
		var el = document.createElement('praisonai-diagram');
		el.setAttribute('theme', mode);
		el.setAttribute('accent', cfg.accent || 'amber');
		el.setAttribute('frame', cfg.frame || 'card');
		el.setAttribute('attribution', cfg.attribution ? 'true' : 'false');
		el.spec = source;
		return el;
	}

	function upgradeGitDiagrams(api, mode) {
		document.querySelectorAll('figure.praison-git-diagram').forEach(function (figure) {
			if (figure.dataset.aidiagramInit === '1') {
				return;
			}
			figure.dataset.aidiagramInit = '1';

			var srcEl = figure.querySelector('.praison-diagram-src');
			if (!srcEl) {
				return;
			}
			var source = String(srcEl.textContent || '').trim();
			if (!source) {
				return;
			}

			var parsed = api.parseVisualSpec(source);
			if (!parsed || !parsed.ok) {
				return;
			}

			var hasClassicSvg = !!figure.querySelector(':scope > svg');
			var el = createDiagramElement(source, mode);

			var wrap = document.createElement('div');
			wrap.className = 'praisonai-diagram-wrap';
			wrap.appendChild(el);

			if (hasClassicSvg) {
				var toggleBar = document.createElement('div');
				toggleBar.className = 'praisonai-diagram-mode';
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'praisonai-diagram-toggle';
				btn.textContent = 'Classic Mermaid';
				btn.setAttribute('aria-label', 'Switch to classic Mermaid diagram');
				btn.addEventListener('click', function () {
					var showingClassic = figure.classList.toggle('is-classic');
					btn.textContent = showingClassic ? 'Interactive View' : 'Classic Mermaid';
					btn.setAttribute(
						'aria-label',
						showingClassic ? 'Switch to interactive PraisonAI Diagram' : 'Switch to classic Mermaid diagram'
					);
				});
				toggleBar.appendChild(btn);
				wrap.appendChild(toggleBar);
			}

			figure.classList.add('is-aidiagram');
			figure.querySelectorAll(':scope > .praison-diagram-full').forEach(function (b) {
				b.remove();
			});
			figure.appendChild(wrap);
		});
	}

	function upgradeMerPressBlocks(api, mode) {
		if (!cfg.autoUpgrade) {
			return;
		}
		document.querySelectorAll('.wp-block-merpress-mermaidjs').forEach(function (block) {
			if (block.dataset.aidiagramInit === '1') {
				return;
			}
			block.dataset.aidiagramInit = '1';

			var srcEl = block.querySelector('.praisonai-diagram-src');
			var merPre = block.querySelector('pre.mermaid');
			var source = '';
			if (srcEl) {
				source = String(srcEl.textContent || '').trim();
			} else if (merPre && !merPre.querySelector('svg')) {
				source = String(merPre.textContent || '').trim();
			}
			if (!source) {
				return;
			}

			var parsed = api.parseVisualSpec(source);
			if (!parsed || !parsed.ok) {
				// Fail closed: let MerPress / Mermaid.js render unsupported diagrams untouched.
				return;
			}

			var el = createDiagramElement(source, mode);
			var wrap = document.createElement('div');
			wrap.className = 'praisonai-diagram-wrap';
			wrap.appendChild(el);

			if (merPre) {
				// Prevent MerPress's deferred mermaid.run() from measuring a display:none node (avoids NaN bbox errors).
				merPre.classList.remove('mermaid');
				merPre.dataset.praisonaiMermaid = '1';

				var toggleBar = document.createElement('div');
				toggleBar.className = 'praisonai-diagram-mode';
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'praisonai-diagram-toggle';
				btn.textContent = 'Classic Mermaid';
				btn.setAttribute('aria-label', 'Switch to classic Mermaid diagram');
				btn.addEventListener('click', function () {
					var showingClassic = block.classList.toggle('is-classic');
					btn.textContent = showingClassic ? 'Interactive View' : 'Classic Mermaid';
					btn.setAttribute(
						'aria-label',
						showingClassic ? 'Switch to interactive PraisonAI Diagram' : 'Switch to classic Mermaid diagram'
					);
					if (showingClassic && window.mermaid && typeof window.mermaid.run === 'function' && !merPre.querySelector('svg')) {
						merPre.classList.add('mermaid');
						window.requestAnimationFrame(function () {
							try {
								window.mermaid.run({ nodes: [merPre] });
							} catch (e) {
								// Ignore Mermaid re-run errors if already processed.
							}
						});
					}
				});
				toggleBar.appendChild(btn);
				wrap.appendChild(toggleBar);
			}

			block.classList.add('is-aidiagram');
			block.appendChild(wrap);
		});
	}

	function upgradeCodeBlocks(api, mode) {
		if (!cfg.autoUpgrade) {
			return;
		}
		var selector = [
			'pre > code.language-mermaid',
			'pre > code.language-diagram',
			'pre > code.language-visual',
			'pre > code.language-praisonai-visual',
			'pre.language-mermaid > code',
			'pre.language-diagram > code',
			'pre.language-visual > code',
			'pre.language-praisonai-visual > code',
		].join(', ');

		document.querySelectorAll(selector).forEach(function (code) {
			var pre = code.parentElement;
			if (!pre || pre.closest('figure.praison-git-diagram') || pre.dataset.aidiagramInit === '1') {
				return;
			}
			pre.dataset.aidiagramInit = '1';

			var source = String(code.textContent || '').trim();
			if (!source) {
				return;
			}

			var parsed = api.parseVisualSpec(source);
			if (!parsed || !parsed.ok) {
				// Fail closed: leave unsupported Mermaid code block untouched.
				return;
			}

			var wrapper = document.createElement('div');
			wrapper.className = 'praisonai-diagram-wrapper';
			wrapper.appendChild(createDiagramElement(source, mode));
			pre.replaceWith(wrapper);
		});
	}

	function hydrateRenderedWrappers(mode) {
		document.querySelectorAll('.praisonai-diagram-wrapper').forEach(function (wrapper) {
			if (wrapper.dataset.aidiagramInit === '1') {
				return;
			}
			var el = wrapper.querySelector('praisonai-diagram');
			var srcEl = wrapper.querySelector('.praisonai-diagram-src');
			if (!el || !srcEl) {
				return;
			}
			wrapper.dataset.aidiagramInit = '1';
			var source = String(srcEl.textContent || '').trim();
			if (!source) {
				return;
			}
			if (el.getAttribute('data-theme-lock') !== 'true') {
				el.setAttribute('theme', mode);
			}
			el.spec = source;
		});
	}

	function init() {
		var api = window.PraisonaiDiagram;
		var mode = detectSiteTheme();
		hydrateRenderedWrappers(mode);
		if (api && typeof api.parseVisualSpec === 'function') {
			upgradeGitDiagrams(api, mode);
			upgradeMerPressBlocks(api, mode);
			upgradeCodeBlocks(api, mode);
		}
		syncThemeAll();

		var observer = new MutationObserver(syncThemeAll);
		observer.observe(document.documentElement, {
			attributes: true,
			attributeFilter: ['data-theme', 'data-color-scheme', 'class'],
		});
		if (document.body) {
			observer.observe(document.body, {
				attributes: true,
				attributeFilter: ['data-theme', 'data-color-scheme', 'class'],
			});
		}
		if (window.matchMedia) {
			var mq = window.matchMedia('(prefers-color-scheme: dark)');
			if (typeof mq.addEventListener === 'function') {
				mq.addEventListener('change', syncThemeAll);
			}
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
