import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	BlockControls,
} from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	ToolbarGroup,
	ToolbarButton,
	ToolbarDropdownMenu,
	Notice,
} from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';

const TEMPLATES = [
	{
		title: __( 'Flowchart (Mermaid)', 'praisonai-diagram' ),
		source: 'flowchart LR\n  A[User Request] --> B[WordPress]\n  B --> C[Cache Hit?]\n  C -->|Yes| D[Serve Page]\n  C -.->|No| E[Render & Cache]',
	},
	{
		title: __( 'Sequence Diagram (Mermaid)', 'praisonai-diagram' ),
		source: 'sequenceDiagram\n  participant Browser\n  participant WordPress\n  participant API\n  Browser->>WordPress: GET /docs\n  WordPress->>API: Fetch latest data\n  API-->>WordPress: 200 JSON\n  WordPress-->>Browser: Render page',
	},
	{
		title: __( 'Pipeline Flow (YAML)', 'praisonai-diagram' ),
		source: 'type: flow\nlabel: Content publishing pipeline\nsteps:\n  - title: Draft\n    note: Block Editor\n  - title: Review\n    note: Editorial check\n  - title: Publish\n    note: CDN invalidation',
	},
	{
		title: __( 'Feedback Loop (YAML)', 'praisonai-diagram' ),
		source: 'type: loop\nlabel: Continuous improvement loop\nsteps:\n  - title: Plan\n  - title: Build\n  - title: Measure\n  - title: Refine',
	},
	{
		title: __( 'Fan-out Architecture (YAML)', 'praisonai-diagram' ),
		source: 'type: fan\nlabel: Multi-channel distribution\nsource:\n  title: WordPress Post\ntargets:\n  - title: Website\n  - title: RSS Feed\n  - title: Newsletter\n  - title: Social',
	},
	{
		title: __( 'Layered Stack (YAML)', 'praisonai-diagram' ),
		source: 'type: stack\nlabel: Platform architecture\nlayers:\n  - title: Presentation\n    note: Block Theme & Web Components\n  - title: Application\n    note: WordPress Core & REST API\n  - title: Storage\n    note: MySQL & Object Cache',
	},
];

export default function Edit( { attributes, setAttributes } ) {
	const { source, theme, accent, frame, attribution } = attributes;
	const [ mode, setMode ] = useState( 'split' );
	const [ parseError, setParseError ] = useState( '' );
	const previewRef = useRef( null );
	const blockProps = useBlockProps( { className: 'praisonai-diagram-editor' } );

	const siteCfg = window.praisonaiDiagramConfig || {};
	const effectiveTheme = theme || ( siteCfg.theme === 'dark' ? 'dark' : 'light' );
	const effectiveAccent = accent || siteCfg.accent || 'amber';
	const effectiveFrame = frame || siteCfg.frame || 'card';
	const effectiveAttribution =
		attribution === 'true'
			? 'true'
			: attribution === 'false'
				? 'false'
				: siteCfg.attribution
					? 'true'
					: 'false';

	useEffect( () => {
		const host = previewRef.current;
		if ( ! host ) {
			return undefined;
		}

		const doc = host.ownerDocument || document;
		const win = doc.defaultView || window;
		let cancelled = false;

		const renderPreview = () => {
			if ( cancelled || ! previewRef.current ) {
				return;
			}
			const api = win.PraisonaiDiagram || window.PraisonaiDiagram;
			const trimmed = ( source || '' ).trim();
			if ( ! trimmed ) {
				host.innerHTML = '';
				setParseError( '' );
				return;
			}

			if ( api && typeof api.parseVisualSpec === 'function' ) {
				const res = api.parseVisualSpec( trimmed );
				if ( ! res || ! res.ok ) {
					setParseError(
						( res && res.error ) ||
							__( 'Unable to parse diagram specification.', 'praisonai-diagram' )
					);
					return;
				}
			}
			setParseError( '' );

			let el = host.querySelector( 'praisonai-diagram' );
			if ( ! el ) {
				el = doc.createElement( 'praisonai-diagram' );
				host.innerHTML = '';
				host.appendChild( el );
			}
			el.setAttribute( 'theme', effectiveTheme );
			el.setAttribute( 'accent', effectiveAccent );
			el.setAttribute( 'frame', effectiveFrame );
			el.setAttribute( 'attribution', effectiveAttribution );
			el.spec = trimmed;
		};

		if ( win.customElements && ! win.customElements.get( 'praisonai-diagram' ) ) {
			win.customElements.whenDefined( 'praisonai-diagram' ).then( renderPreview );
		} else {
			renderPreview();
		}

		return () => {
			cancelled = true;
		};
	}, [ source, effectiveTheme, effectiveAccent, effectiveFrame, effectiveAttribution, mode ] );

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						label={ __( 'Split view', 'praisonai-diagram' ) }
						isPressed={ mode === 'split' }
						onClick={ () => setMode( 'split' ) }
					>
						{ __( 'Split', 'praisonai-diagram' ) }
					</ToolbarButton>
					<ToolbarButton
						label={ __( 'Live preview only', 'praisonai-diagram' ) }
						isPressed={ mode === 'preview' }
						onClick={ () => setMode( 'preview' ) }
					>
						{ __( 'Preview', 'praisonai-diagram' ) }
					</ToolbarButton>
					<ToolbarButton
						label={ __( 'Source code only', 'praisonai-diagram' ) }
						isPressed={ mode === 'code' }
						onClick={ () => setMode( 'code' ) }
					>
						{ __( 'Code', 'praisonai-diagram' ) }
					</ToolbarButton>
				</ToolbarGroup>
				<ToolbarGroup>
					<ToolbarDropdownMenu
						icon="layout"
						label={ __( 'Insert starter template', 'praisonai-diagram' ) }
						controls={ TEMPLATES.map( ( tpl ) => ( {
							title: tpl.title,
							onClick: () => setAttributes( { source: tpl.source } ),
						} ) ) }
					/>
				</ToolbarGroup>
			</BlockControls>

			<InspectorControls>
				<PanelBody title={ __( 'Diagram Display', 'praisonai-diagram' ) } initialOpen={ true }>
					<SelectControl
						label={ __( 'Theme', 'praisonai-diagram' ) }
						value={ theme }
						options={ [
							{ label: __( 'Inherit site default', 'praisonai-diagram' ), value: '' },
							{ label: __( 'Auto (follow site)', 'praisonai-diagram' ), value: 'auto' },
							{ label: __( 'Light', 'praisonai-diagram' ), value: 'light' },
							{ label: __( 'Dark', 'praisonai-diagram' ), value: 'dark' },
						] }
						onChange={ ( val ) => setAttributes( { theme: val } ) }
					/>
					<SelectControl
						label={ __( 'Accent Color', 'praisonai-diagram' ) }
						value={ accent }
						options={ [
							{ label: __( 'Inherit site default', 'praisonai-diagram' ), value: '' },
							{ label: __( 'Amber', 'praisonai-diagram' ), value: 'amber' },
							{ label: __( 'Indigo', 'praisonai-diagram' ), value: 'indigo' },
							{ label: __( 'Teal', 'praisonai-diagram' ), value: 'teal' },
							{ label: __( 'Rose', 'praisonai-diagram' ), value: 'rose' },
						] }
						onChange={ ( val ) => setAttributes( { accent: val } ) }
					/>
					<SelectControl
						label={ __( 'Frame Style', 'praisonai-diagram' ) }
						value={ frame }
						options={ [
							{ label: __( 'Inherit site default', 'praisonai-diagram' ), value: '' },
							{ label: __( 'Card (full toolbar & footer)', 'praisonai-diagram' ), value: 'card' },
							{ label: __( 'Minimal (floating hover toolbar)', 'praisonai-diagram' ), value: 'minimal' },
							{ label: __( 'None (canvas only)', 'praisonai-diagram' ), value: 'none' },
						] }
						onChange={ ( val ) => setAttributes( { frame: val } ) }
					/>
					<SelectControl
						label={ __( 'Footer Attribution Link', 'praisonai-diagram' ) }
						value={ attribution }
						options={ [
							{ label: __( 'Inherit site default', 'praisonai-diagram' ), value: '' },
							{ label: __( 'Hide', 'praisonai-diagram' ), value: 'false' },
							{ label: __( 'Show subtle link', 'praisonai-diagram' ), value: 'true' },
						] }
						onChange={ ( val ) => setAttributes( { attribution: val } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className={ `praisonai-diagram-editor__grid is-${ mode }` }>
					{ mode !== 'preview' && (
						<div className="praisonai-diagram-editor__code">
							<label className="praisonai-diagram-editor__label" htmlFor={ `praisonai-src-${ blockProps.id }` }>
								{ __( 'Mermaid or YAML Diagram Source', 'praisonai-diagram' ) }
							</label>
							<textarea
								id={ `praisonai-src-${ blockProps.id }` }
								className="praisonai-diagram-editor__textarea"
								value={ source }
								onChange={ ( e ) => setAttributes( { source: e.target.value } ) }
								rows={ 8 }
								spellCheck={ false }
								placeholder={ __( 'flowchart LR\n  A[Start] --> B[End]', 'praisonai-diagram' ) }
							/>
						</div>
					) }

					{ mode !== 'code' && (
						<div className="praisonai-diagram-editor__preview">
							{ parseError && (
								<Notice status="warning" isDismissible={ false }>
									{ parseError }
								</Notice>
							) }
							<div ref={ previewRef } className="praisonai-diagram-editor__canvas" />
						</div>
					) }
				</div>
			</div>
		</>
	);
}
