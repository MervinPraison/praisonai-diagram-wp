<?php
/**
 * Conditional script and style registration for PraisonAI Diagram.
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and conditionally enqueues self-hosted diagram assets.
 */
class PraisonAI_Diagram_Assets {

	/**
	 * Tracks whether inline config has been attached.
	 *
	 * @var bool
	 */
	private static $config_localized = false;

	/**
	 * Hook into WordPress lifecycle.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_assets' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue_frontend' ), 20 );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_editor_engine' ) );
		add_action( 'enqueue_block_assets', array( __CLASS__, 'enqueue_editor_iframe_engine' ) );
		add_filter( 'no_texturize_tags', array( __CLASS__, 'exclude_from_texturize' ) );
	}

	/**
	 * Shield custom <praisonai-diagram> tag from WordPress wptexturize().
	 *
	 * @param array<int, string> $tags Excluded HTML tags.
	 * @return array<int, string>
	 */
	public static function exclude_from_texturize( $tags ) {
		$tags[] = 'praisonai-diagram';
		return $tags;
	}

	/**
	 * Register self-hosted styles and scripts.
	 *
	 * @return void
	 */
	public static function register_assets() {
		$ver = PRAISONAI_DIAGRAM_VERSION;

		wp_register_style(
			'praisonai-diagram',
			PRAISONAI_DIAGRAM_URL . 'assets/css/wp-diagram.css',
			array(),
			$ver
		);

		wp_register_script(
			'praisonai-diagram-engine',
			PRAISONAI_DIAGRAM_URL . 'assets/js/aidiagram.min.js',
			array(),
			$ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_register_script(
			'praisonai-diagram-frontend',
			PRAISONAI_DIAGRAM_URL . 'assets/js/wp-diagram.js',
			array( 'praisonai-diagram-engine' ),
			$ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Build JSON configuration exposed to frontend and editor scripts.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_js_config() {
		$settings = PraisonAI_Diagram_Settings::get_all();
		return array(
			'theme'        => (string) $settings['theme'],
			'accent'       => (string) $settings['accent'],
			'frame'        => (string) $settings['frame'],
			'attribution'  => (bool) $settings['attribution'],
			'autoUpgrade'  => (bool) $settings['auto_upgrade'],
			'darkSelector' => (string) $settings['dark_selector'],
		);
	}

	/**
	 * Enqueue the engine in the Block Editor parent window so live previews work.
	 *
	 * @return void
	 */
	public static function enqueue_editor_engine() {
		wp_enqueue_script( 'praisonai-diagram-engine' );
		wp_add_inline_script(
			'praisonai-diagram-engine',
			'window.praisonaiDiagramConfig = ' . wp_json_encode( self::get_js_config() ) . ';',
			'before'
		);
	}

	/**
	 * Also enqueue the engine inside the WordPress 6.3+ block editor iframe canvas.
	 *
	 * @return void
	 */
	public static function enqueue_editor_iframe_engine() {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_script( 'praisonai-diagram-engine' );
	}

	/**
	 * Enqueue frontend assets on demand. Safe to call multiple times.
	 *
	 * @return void
	 */
	public static function enqueue_frontend() {
		wp_enqueue_style( 'praisonai-diagram' );
		wp_enqueue_script( 'praisonai-diagram-engine' );
		wp_enqueue_script( 'praisonai-diagram-frontend' );

		if ( ! self::$config_localized ) {
			self::$config_localized = true;
			wp_add_inline_script(
				'praisonai-diagram-frontend',
				'window.praisonaiDiagramConfig = ' . wp_json_encode( self::get_js_config() ) . ';',
				'before'
			);
		}
	}

	/**
	 * Determine whether the current frontend request needs diagram assets.
	 *
	 * @return bool
	 */
	public static function should_enqueue() {
		if ( is_admin() ) {
			return false;
		}

		$should = false;

		if ( is_singular() ) {
			$post = get_post();
			if ( $post instanceof WP_Post ) {
				$content = (string) $post->post_content;
				if (
					has_block( 'praisonai/diagram', $post )
					|| has_shortcode( $content, 'praisonai_diagram' )
					|| has_shortcode( $content, 'aidiagram' )
					|| false !== strpos( $content, '<praisonai-diagram' )
					|| false !== strpos( $content, 'praison-git-diagram' )
				) {
					$should = true;
				} elseif ( (bool) PraisonAI_Diagram_Settings::get( 'auto_upgrade' ) ) {
					$markers = array(
						'language-mermaid',
						'language-diagram',
						'language-visual',
						'language-praisonai-visual',
						'```mermaid',
						'```diagram',
						'```visual',
					);
					foreach ( $markers as $marker ) {
						if ( false !== strpos( $content, $marker ) ) {
							$should = true;
							break;
						}
					}
				}
			}
		}

		/**
		 * Filter whether PraisonAI Diagram frontend assets should enqueue.
		 *
		 * Useful for custom templates or virtual routes (such as /docs/).
		 *
		 * @param bool $should Whether assets should load on the current request.
		 */
		return (bool) apply_filters( 'praisonai_diagram_should_enqueue', $should );
	}

	/**
	 * Conditionally enqueue assets on wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public static function maybe_enqueue_frontend() {
		if ( self::should_enqueue() ) {
			self::enqueue_frontend();
		}
	}
}
