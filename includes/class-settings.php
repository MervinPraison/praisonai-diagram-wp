<?php
/**
 * Settings API registration and admin page for PraisonAI Diagram.
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages plugin options and the Settings -> PraisonAI Diagram screen.
 */
class PraisonAI_Diagram_Settings {

	/**
	 * WordPress option key.
	 *
	 * @var string
	 */
	const OPTION_KEY = 'praisonai_diagram_settings';

	/**
	 * Allowed theme values.
	 *
	 * @var array<int, string>
	 */
	const ALLOWED_THEMES = array( 'auto', 'light', 'dark' );

	/**
	 * Allowed accent presets.
	 *
	 * @var array<int, string>
	 */
	const ALLOWED_ACCENTS = array( 'amber', 'indigo', 'teal', 'rose' );

	/**
	 * Allowed frame chrome styles.
	 *
	 * @var array<int, string>
	 */
	const ALLOWED_FRAMES = array( 'card', 'minimal', 'none' );

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Return default plugin settings.
	 *
	 * Note: attribution defaults to false in compliance with WordPress.org
	 * Plugin Guideline 10 (no unrequested front-end credit links).
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'theme'         => 'auto',
			'accent'        => 'amber',
			'frame'         => 'card',
			'attribution'   => false,
			'auto_upgrade'  => true,
			'dark_selector' => 'html[data-theme="dark"], html.dark, body.dark-mode, body.is-dark-theme',
		);
	}

	/**
	 * Read merged settings with defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_all() {
		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return wp_parse_args( $stored, self::defaults() );
	}

	/**
	 * Read a single setting value.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$all = self::get_all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Sanitize settings payload from the Settings API.
	 *
	 * @param mixed $input Raw option input.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$theme = isset( $input['theme'] ) ? sanitize_key( (string) $input['theme'] ) : $defaults['theme'];
		if ( ! in_array( $theme, self::ALLOWED_THEMES, true ) ) {
			$theme = $defaults['theme'];
		}

		$accent = isset( $input['accent'] ) ? sanitize_key( (string) $input['accent'] ) : $defaults['accent'];
		if ( ! in_array( $accent, self::ALLOWED_ACCENTS, true ) ) {
			$accent = $defaults['accent'];
		}

		$frame = isset( $input['frame'] ) ? sanitize_key( (string) $input['frame'] ) : $defaults['frame'];
		if ( ! in_array( $frame, self::ALLOWED_FRAMES, true ) ) {
			$frame = $defaults['frame'];
		}

		$dark_selector = isset( $input['dark_selector'] ) ? sanitize_text_field( (string) $input['dark_selector'] ) : $defaults['dark_selector'];
		$dark_selector = trim( (string) preg_replace( '/[^A-Za-z0-9_\-\.\#\[\]="\',:\s>+~*]/', '', $dark_selector ) );
		if ( '' === $dark_selector ) {
			$dark_selector = $defaults['dark_selector'];
		}

		return array(
			'theme'         => $theme,
			'accent'        => $accent,
			'frame'         => $frame,
			'attribution'   => ! empty( $input['attribution'] ),
			'auto_upgrade'  => ! empty( $input['auto_upgrade'] ),
			'dark_selector' => $dark_selector,
		);
	}

	/**
	 * Add page under Settings menu.
	 *
	 * @return void
	 */
	public static function register_menu() {
		add_options_page(
			__( 'PraisonAI Diagram', 'praisonai-diagram' ),
			__( 'PraisonAI Diagram', 'praisonai-diagram' ),
			'manage_options',
			'praisonai-diagram',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Register settings, sections, and fields.
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			'praisonai_diagram_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section(
			'praisonai_diagram_appearance',
			__( 'Default Appearance', 'praisonai-diagram' ),
			array( __CLASS__, 'render_appearance_intro' ),
			'praisonai-diagram'
		);

		add_settings_field(
			'theme',
			__( 'Default Theme', 'praisonai-diagram' ),
			array( __CLASS__, 'render_select_field' ),
			'praisonai-diagram',
			'praisonai_diagram_appearance',
			array(
				'key'         => 'theme',
				'options'     => array(
					'auto'  => __( 'Auto (follow site dark mode / OS preference)', 'praisonai-diagram' ),
					'light' => __( 'Light', 'praisonai-diagram' ),
					'dark'  => __( 'Dark', 'praisonai-diagram' ),
				),
				'description' => __( 'Individual blocks and shortcodes can override this.', 'praisonai-diagram' ),
			)
		);

		add_settings_field(
			'accent',
			__( 'Default Accent Color', 'praisonai-diagram' ),
			array( __CLASS__, 'render_select_field' ),
			'praisonai-diagram',
			'praisonai_diagram_appearance',
			array(
				'key'     => 'accent',
				'options' => array(
					'amber'  => __( 'Amber', 'praisonai-diagram' ),
					'indigo' => __( 'Indigo', 'praisonai-diagram' ),
					'teal'   => __( 'Teal', 'praisonai-diagram' ),
					'rose'   => __( 'Rose', 'praisonai-diagram' ),
				),
			)
		);

		add_settings_field(
			'frame',
			__( 'Default Frame Style', 'praisonai-diagram' ),
			array( __CLASS__, 'render_select_field' ),
			'praisonai-diagram',
			'praisonai_diagram_appearance',
			array(
				'key'         => 'frame',
				'options'     => array(
					'card'    => __( 'Card (full toolbar, border, and footer)', 'praisonai-diagram' ),
					'minimal' => __( 'Minimal (frameless canvas with floating hover toolbar)', 'praisonai-diagram' ),
					'none'    => __( 'None (canvas only, no border or toolbar)', 'praisonai-diagram' ),
				),
				'description' => __( 'Choose whether diagrams appear inside a card or blend directly into your page.', 'praisonai-diagram' ),
			)
		);

		add_settings_section(
			'praisonai_diagram_behavior',
			__( 'Behavior & Integration', 'praisonai-diagram' ),
			'__return_empty_string',
			'praisonai-diagram'
		);

		add_settings_field(
			'auto_upgrade',
			__( 'Auto-Upgrade Code Blocks', 'praisonai-diagram' ),
			array( __CLASS__, 'render_checkbox_field' ),
			'praisonai-diagram',
			'praisonai_diagram_behavior',
			array(
				'key'         => 'auto_upgrade',
				'label'       => __( 'Automatically upgrade Mermaid and YAML code blocks (language-mermaid, language-diagram, language-visual)', 'praisonai-diagram' ),
				'description' => __( 'Unsupported Mermaid syntax fails closed and keeps the original code or pre-rendered SVG untouched.', 'praisonai-diagram' ),
			)
		);

		add_settings_field(
			'dark_selector',
			__( 'Dark Mode CSS Selector', 'praisonai-diagram' ),
			array( __CLASS__, 'render_text_field' ),
			'praisonai-diagram',
			'praisonai_diagram_behavior',
			array(
				'key'         => 'dark_selector',
				'description' => __( 'Comma-separated CSS selectors matched when Default Theme is set to Auto.', 'praisonai-diagram' ),
			)
		);

		add_settings_field(
			'attribution',
			__( 'Footer Attribution Link', 'praisonai-diagram' ),
			array( __CLASS__, 'render_checkbox_field' ),
			'praisonai-diagram',
			'praisonai_diagram_behavior',
			array(
				'key'         => 'attribution',
				'label'       => __( 'Show a subtle "PraisonAI Diagram" credit link in the diagram footer (optional)', 'praisonai-diagram' ),
				'description' => __( 'Disabled by default. Enable only if you wish to credit PraisonAI Diagram on public pages.', 'praisonai-diagram' ),
			)
		);
	}

	/**
	 * Section description.
	 *
	 * @return void
	 */
	public static function render_appearance_intro() {
		echo '<p>' . esc_html__( 'Configure default styling for all PraisonAI Diagram blocks, shortcodes, and auto-upgraded Mermaid code blocks. All assets are 100% self-hosted with zero external CDN requests.', 'praisonai-diagram' ) . '</p>';
	}

	/**
	 * Render a select field.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 * @return void
	 */
	public static function render_select_field( $args ) {
		$key     = (string) $args['key'];
		$value   = (string) self::get( $key );
		$options = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array();
		$name    = self::OPTION_KEY . '[' . $key . ']';
		$id      = 'praisonai-diagram-' . $key;

		echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( $options as $opt_val => $opt_label ) {
			echo '<option value="' . esc_attr( $opt_val ) . '"' . selected( $value, $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
		}
		echo '</select>';

		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( (string) $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render a checkbox field.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 * @return void
	 */
	public static function render_checkbox_field( $args ) {
		$key   = (string) $args['key'];
		$value = (bool) self::get( $key );
		$name  = self::OPTION_KEY . '[' . $key . ']';
		$id    = 'praisonai-diagram-' . $key;

		echo '<label for="' . esc_attr( $id ) . '">';
		echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( $value, true, false ) . ' /> ';
		echo esc_html( (string) ( $args['label'] ?? '' ) );
		echo '</label>';

		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( (string) $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render a text input field.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 * @return void
	 */
	public static function render_text_field( $args ) {
		$key   = (string) $args['key'];
		$value = (string) self::get( $key );
		$name  = self::OPTION_KEY . '[' . $key . ']';
		$id    = 'praisonai-diagram-' . $key;

		echo '<input type="text" class="regular-text code" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';

		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( (string) $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render the Settings admin page.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'PraisonAI Diagram Settings', 'praisonai-diagram' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'praisonai_diagram_group' );
				do_settings_sections( 'praisonai-diagram' );
				submit_button();
				?>
			</form>
			<hr />
			<h2><?php echo esc_html__( 'Quick Usage', 'praisonai-diagram' ); ?></h2>
			<p><?php echo esc_html__( '1. Block Editor: Insert the "PraisonAI Diagram" block to write Mermaid or YAML diagrams with live interactive preview.', 'praisonai-diagram' ); ?></p>
			<p><?php echo esc_html__( '2. Shortcode:', 'praisonai-diagram' ); ?></p>
			<pre><code><?php echo esc_html( "[praisonai_diagram theme=\"auto\" accent=\"amber\" frame=\"card\"]\nflowchart LR\n  A[Author] --> B[WordPress] --> C[Interactive Diagram]\n[/praisonai_diagram]" ); ?></code></pre>
			<p><?php echo esc_html__( '3. Code Block Auto-Upgrade: Add the CSS class "language-mermaid" or "language-diagram" to any Core Code block (or use Markdown code fences with PraisonAI Git Posts).', 'praisonai-diagram' ); ?></p>
		</div>
		<?php
	}
}
