<?php
/**
 * Standalone PHP unit tests for PraisonAI Diagram (zero external test deps).
 *
 * Run: php tests/test-php.php
 */

declare(strict_types=1);

// Minimal WordPress function stubs so tests run both in CI and locally without WP bootstrap.
define( 'ABSPATH', __DIR__ . '/../' );

$GLOBALS['praisonai_test_options']  = array();
$GLOBALS['praisonai_test_enqueued'] = false;

function plugin_dir_path( string $file ): string { return dirname( $file ) . '/'; }
function plugin_dir_url( string $file ): string { return 'https://example.test/wp-content/plugins/praisonai-diagram/'; }
function plugin_basename( string $file ): string { return 'praisonai-diagram/praisonai-diagram.php'; }
function add_action( string $hook, $cb, int $prio = 10 ): void {}
function add_filter( string $hook, $cb, int $prio = 10 ): void {}
function add_shortcode( string $tag, $cb ): void {}
function get_option( string $key, $default = false ) { return $GLOBALS['praisonai_test_options'][ $key ] ?? $default; }
function wp_parse_args( $args, array $defaults = array() ): array { return array_merge( $defaults, is_array( $args ) ? $args : array() ); }
function sanitize_key( string $key ): string { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) ); }
function sanitize_text_field( string $str ): string { return trim( strip_tags( $str ) ); }
function sanitize_html_class( string $cls ): string { return preg_replace( '/[^A-Za-z0-9_-]/', '', $cls ); }
function esc_attr( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function esc_html( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function esc_url( string $url ): string { return htmlspecialchars( $url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function esc_html__( string $text, string $domain = 'default' ): string { return esc_html( $text ); }
function __( string $text, string $domain = 'default' ): string { return $text; }
function wp_enqueue_style( string $handle ): void {}
function wp_enqueue_script( string $handle ): void { $GLOBALS['praisonai_test_enqueued'] = true; }
function wp_add_inline_script( string $handle, string $data, string $pos = 'after' ): void {}
function wp_json_encode( $data ) { return json_encode( $data ); }
function is_admin(): bool { return false; }
function shortcode_atts( array $pairs, array $atts, string $shortcode = '' ): array {
	$out = array();
	foreach ( $pairs as $name => $default ) {
		$out[ $name ] = array_key_exists( $name, $atts ) ? $atts[ $name ] : $default;
	}
	return $out;
}

require_once __DIR__ . '/../praisonai-diagram.php';

$passed = 0;
function assert_true( bool $cond, string $msg ): void {
	global $passed;
	if ( ! $cond ) {
		fwrite( STDERR, "FAIL: {$msg}\n" );
		exit( 1 );
	}
	$passed++;
}

// 1. Defaults comply with WordPress.org Guideline 10 (attribution off by default).
$defaults = PraisonAI_Diagram_Settings::defaults();
assert_true( false === $defaults['attribution'], 'Default attribution must be false (WP.org Guideline 10)' );
assert_true( 'auto' === $defaults['theme'], 'Default theme must be auto' );
assert_true( true === $defaults['auto_upgrade'], 'Default auto_upgrade must be true' );

// 2. Settings sanitization rejects invalid enums and strips script tags.
$san = PraisonAI_Diagram_Settings::sanitize(
	array(
		'theme'         => 'evil',
		'accent'        => 'neon',
		'frame'         => 'bogus',
		'attribution'   => '1',
		'auto_upgrade'  => '',
		'dark_selector' => 'html.dark<script>alert(1)</script>;body.dark',
	)
);
assert_true( 'auto' === $san['theme'], 'Invalid theme falls back to auto' );
assert_true( 'amber' === $san['accent'], 'Invalid accent falls back to amber' );
assert_true( 'card' === $san['frame'], 'Invalid frame falls back to card' );
assert_true( true === $san['attribution'], 'Checkbox truthy sets attribution true' );
assert_true( false === $san['auto_upgrade'], 'Empty checkbox sets auto_upgrade false' );
assert_true( false === strpos( $san['dark_selector'], '<script' ), 'dark_selector strips HTML tags' );
assert_true( false === strpos( $san['dark_selector'], ';' ), 'dark_selector strips semicolons' );

// 3. Shortcode normalization reverses wpautop and decodes arrow entities cleanly.
$raw_sc = "</p>\n<p>flowchart LR<br />\n  A[Start] --&gt; B[Network &amp; Firewall]<br />\n  B --&gt; C[Done]</p>\n<p>";
$norm   = PraisonAI_Diagram_Shortcode::normalize_content( $raw_sc );
assert_true( false !== strpos( $norm, 'A[Start] --> B[Network & Firewall]' ), 'Shortcode normalization restores --> and &' );
assert_true( false === strpos( $norm, '<p>' ) && false === strpos( $norm, '<br' ), 'Shortcode normalization strips wpautop tags' );

// 4. Renderer escapes XSS payloads and stores source inside shielded <pre class="praisonai-diagram-src" hidden>.
$xss_html = PraisonAI_Diagram_Renderer::render(
	'flowchart LR' . "\n" . '  A[<img src=x onerror=alert(1)>] --> B[Safe]',
	array(
		'theme'       => 'dark',
		'accent'      => 'teal',
		'frame'       => 'minimal',
		'align'       => 'wide" onclick="alert(1)',
		'class_name'  => 'my-cls" onmouseover="alert(1)',
		'attribution' => 'false',
	)
);
assert_true( false !== strpos( $xss_html, '<pre class="praisonai-diagram-src" hidden>' ), 'Renderer uses hidden pre source container' );
assert_true( false === strpos( $xss_html, '<img src=x' ), 'Renderer escapes HTML tags in source' );
assert_true( false !== strpos( $xss_html, '&lt;img src=x onerror=alert(1)&gt;' ), 'Renderer HTML-escapes angle brackets' );
assert_true( false === strpos( $xss_html, 'onclick=' ), 'Renderer rejects invalid align injection' );
assert_true( false === strpos( $xss_html, 'onmouseover=' ), 'Renderer sanitizes class_name' );
assert_true( false !== strpos( $xss_html, 'data-theme-lock="true"' ), 'Explicit theme sets data-theme-lock' );
assert_true( false !== strpos( $xss_html, 'attribution="false"' ), 'Explicit attribution="false" honored' );

// 5. Block dynamic render callback returns empty for blank source and valid HTML for real source.
assert_true( '' === PraisonAI_Diagram_Block::render( array( 'source' => '   ' ) ), 'Empty block returns empty string' );
$blk_html = PraisonAI_Diagram_Block::render(
	array(
		'source' => "type: flow\nsteps: [Plan, Build]",
		'accent' => 'indigo',
		'frame'  => 'none',
	)
);
assert_true( false !== strpos( $blk_html, 'accent="indigo"' ), 'Block passes accent override' );
assert_true( false !== strpos( $blk_html, 'frame="none"' ), 'Block passes frame override' );
assert_true( false === strpos( $blk_html, 'data-theme-lock' ), 'Auto theme does not lock theme' );

// 6. Shortcode excludes praisonai_diagram and aidiagram from wptexturize.
$tags = PraisonAI_Diagram_Shortcode::exclude_from_texturize( array() );
assert_true( in_array( 'praisonai_diagram', $tags, true ) && in_array( 'aidiagram', $tags, true ), 'Shortcodes excluded from wptexturize' );

// 7. MerPress block filter preserves raw Mermaid source in hidden pre before Mermaid.js runs.
$mer_in  = '<div class="wp-block-merpress-mermaidjs"><pre class="mermaid">graph TD' . "\n" . '  A[One] --&gt; B[Two]</pre></div>';
$mer_out = PraisonAI_Diagram_Assets::preserve_merpress_source( $mer_in, array() );
assert_true( false !== strpos( $mer_out, '<pre class="praisonai-diagram-src" hidden>' ), 'MerPress filter injects hidden source pre' );
assert_true( false !== strpos( $mer_out, 'A[One] --&gt; B[Two]' ), 'MerPress filter preserves escaped Mermaid source' );
// Idempotent second call
assert_true( $mer_out === PraisonAI_Diagram_Assets::preserve_merpress_source( $mer_out, array() ), 'MerPress filter is idempotent' );

echo "PHP unit tests passed ({$passed} assertions)\n";
