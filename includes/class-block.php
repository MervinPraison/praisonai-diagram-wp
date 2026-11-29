<?php
/**
 * Gutenberg block registration and dynamic rendering for praisonai/diagram.
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the native Gutenberg block via block.json.
 */
class PraisonAI_Diagram_Block {

	/**
	 * Hook block registration into init.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register block metadata from blocks/diagram/build/block.json.
	 *
	 * @return void
	 */
	public static function register() {
		$build_dir = PRAISONAI_DIAGRAM_DIR . 'blocks/diagram/build';
		if ( ! file_exists( $build_dir . '/block.json' ) ) {
			return;
		}

		register_block_type(
			$build_dir,
			array(
				'render_callback' => array( __CLASS__, 'render' ),
			)
		);
	}

	/**
	 * Dynamic render callback for praisonai/diagram.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string Rendered HTML.
	 */
	public static function render( $attributes ) {
		if ( ! is_array( $attributes ) ) {
			return '';
		}

		$source = isset( $attributes['source'] ) ? (string) $attributes['source'] : '';
		if ( '' === trim( $source ) ) {
			return '';
		}

		return PraisonAI_Diagram_Renderer::render(
			$source,
			array(
				'theme'       => isset( $attributes['theme'] ) ? (string) $attributes['theme'] : '',
				'accent'      => isset( $attributes['accent'] ) ? (string) $attributes['accent'] : '',
				'frame'       => isset( $attributes['frame'] ) ? (string) $attributes['frame'] : '',
				'attribution' => isset( $attributes['attribution'] ) ? (string) $attributes['attribution'] : '',
				'align'       => isset( $attributes['align'] ) ? (string) $attributes['align'] : '',
				'class_name'  => isset( $attributes['className'] ) ? (string) $attributes['className'] : '',
			)
		);
	}
}
