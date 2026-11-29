<?php
/**
 * Shortcode handler for [praisonai_diagram] and [aidiagram].
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers shortcodes and shields diagram arrows from wptexturize / wpautop.
 */
class PraisonAI_Diagram_Shortcode {

	/**
	 * Register WordPress hooks and shortcodes.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'praisonai_diagram', array( __CLASS__, 'handle' ) );
		add_shortcode( 'aidiagram', array( __CLASS__, 'handle' ) );
		add_filter( 'no_texturize_shortcodes', array( __CLASS__, 'exclude_from_texturize' ) );
	}

	/**
	 * Prevent wptexturize from turning --> arrows or quotes into typographic entities.
	 *
	 * @param array<int, string> $shortcodes Existing excluded shortcodes.
	 * @return array<int, string>
	 */
	public static function exclude_from_texturize( $shortcodes ) {
		$shortcodes[] = 'praisonai_diagram';
		$shortcodes[] = 'aidiagram';
		return $shortcodes;
	}

	/**
	 * Clean content inside the shortcode while preserving Mermaid/YAML syntax.
	 *
	 * @param string $content Raw shortcode inner content.
	 * @return string Cleaned diagram source.
	 */
	public static function normalize_content( $content ) {
		$raw = (string) $content;
		// Reverse wpautop paragraph and break wrappers that Classic Editor inserts.
		$raw = (string) preg_replace( '#<br\s*/?>\s*\r?\n#i', "\n", $raw );
		$raw = (string) preg_replace( '#</p>\s*<p>#i', "\n\n", $raw );
		$raw = (string) preg_replace( '#^\s*</p>|<p>\s*$#i', '', $raw );
		$raw = str_ireplace( array( '<p>', '</p>' ), '', $raw );
		// Decode HTML entities (e.g. --&gt; back to -->) while preserving text.
		$raw = html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		// Normalize line endings.
		$raw = str_replace( array( "\r\n", "\r" ), "\n", $raw );
		return trim( $raw );
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array<string, mixed>|string $atts    Shortcode attributes.
	 * @param string|null                 $content Enclosed diagram source.
	 * @param string                      $tag     Shortcode tag name.
	 * @return string Rendered HTML.
	 */
	public static function handle( $atts, $content = null, $tag = 'praisonai_diagram' ) {
		$atts = shortcode_atts(
			array(
				'theme'       => '',
				'accent'      => '',
				'frame'       => '',
				'attribution' => '',
				'align'       => '',
				'class'       => '',
			),
			is_array( $atts ) ? $atts : array(),
			$tag
		);

		$source = self::normalize_content( (string) $content );
		if ( '' === $source ) {
			return '';
		}

		return PraisonAI_Diagram_Renderer::render(
			$source,
			array(
				'theme'       => $atts['theme'],
				'accent'      => $atts['accent'],
				'frame'       => $atts['frame'],
				'attribution' => $atts['attribution'],
				'align'       => $atts['align'],
				'class_name'  => $atts['class'],
			)
		);
	}
}
