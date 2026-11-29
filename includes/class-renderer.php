<?php
/**
 * Shared HTML renderer for PraisonAI Diagram blocks and shortcodes.
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders sanitized <praisonai-diagram> markup with safe attribute resolution.
 */
class PraisonAI_Diagram_Renderer {

	/**
	 * Render a diagram element from raw Mermaid or YAML source.
	 *
	 * @param string               $source Raw Mermaid or YAML diagram source.
	 * @param array<string, mixed> $args   Optional overrides: theme, accent, frame, attribution, align, class_name.
	 * @return string Safe HTML output.
	 */
	public static function render( $source, $args = array() ) {
		$raw = trim( (string) $source );
		if ( '' === $raw ) {
			return '';
		}

		PraisonAI_Diagram_Assets::enqueue_frontend();

		$defaults = PraisonAI_Diagram_Settings::get_all();

		$theme = isset( $args['theme'] ) && '' !== (string) $args['theme']
			? sanitize_key( (string) $args['theme'] )
			: (string) $defaults['theme'];
		if ( ! in_array( $theme, PraisonAI_Diagram_Settings::ALLOWED_THEMES, true ) ) {
			$theme = (string) $defaults['theme'];
		}

		$accent = isset( $args['accent'] ) && '' !== (string) $args['accent']
			? sanitize_key( (string) $args['accent'] )
			: (string) $defaults['accent'];
		if ( ! in_array( $accent, PraisonAI_Diagram_Settings::ALLOWED_ACCENTS, true ) ) {
			$accent = (string) $defaults['accent'];
		}

		$frame = isset( $args['frame'] ) && '' !== (string) $args['frame']
			? sanitize_key( (string) $args['frame'] )
			: (string) $defaults['frame'];
		if ( ! in_array( $frame, PraisonAI_Diagram_Settings::ALLOWED_FRAMES, true ) ) {
			$frame = (string) $defaults['frame'];
		}

		$attribution = (bool) $defaults['attribution'];
		if ( isset( $args['attribution'] ) && '' !== $args['attribution'] && null !== $args['attribution'] ) {
			$attr_raw = strtolower( trim( (string) $args['attribution'] ) );
			if ( in_array( $attr_raw, array( 'true', '1', 'yes', 'on' ), true ) ) {
				$attribution = true;
			} elseif ( in_array( $attr_raw, array( 'false', '0', 'no', 'off' ), true ) ) {
				$attribution = false;
			}
		}

		$classes = array( 'praisonai-diagram-wrapper' );
		if ( ! empty( $args['align'] ) ) {
			$align = sanitize_html_class( (string) $args['align'] );
			if ( in_array( $align, array( 'wide', 'full', 'center', 'left', 'right' ), true ) ) {
				$classes[] = 'align' . $align;
			}
		}
		if ( ! empty( $args['class_name'] ) ) {
			foreach ( preg_split( '/\s+/', (string) $args['class_name'] ) as $cls ) {
				$clean = sanitize_html_class( $cls );
				if ( '' !== $clean ) {
					$classes[] = $clean;
				}
			}
		}

		$extra_attrs = '';
		if ( 'auto' !== $theme ) {
			$extra_attrs .= ' data-theme-lock="true"';
		}

		return sprintf(
			'<div class="%1$s"><praisonai-diagram theme="%2$s" accent="%3$s" frame="%4$s" attribution="%5$s"%6$s></praisonai-diagram><pre class="praisonai-diagram-src" hidden>%7$s</pre></div>',
			esc_attr( implode( ' ', array_unique( $classes ) ) ),
			esc_attr( $theme ),
			esc_attr( $accent ),
			esc_attr( $frame ),
			esc_attr( $attribution ? 'true' : 'false' ),
			$extra_attrs,
			esc_html( $raw )
		);
	}
}
