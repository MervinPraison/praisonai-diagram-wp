<?php
/**
 * Plugin Name:       PraisonAI Diagram
 * Plugin URI:        https://diagram.praison.ai
 * Description:       Interactive, self-hosted animated diagrams for WordPress. Turn Mermaid flowcharts, sequence diagrams, and YAML specs into interactive walkthroughs via Gutenberg block, shortcode, or automatic code-block upgrade.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Mervin Praison
 * Author URI:        https://mer.vin
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       praisonai-diagram
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRAISONAI_DIAGRAM_VERSION', '1.0.0' );
define( 'PRAISONAI_DIAGRAM_FILE', __FILE__ );
define( 'PRAISONAI_DIAGRAM_DIR', plugin_dir_path( __FILE__ ) );
define( 'PRAISONAI_DIAGRAM_URL', plugin_dir_url( __FILE__ ) );

require_once PRAISONAI_DIAGRAM_DIR . 'includes/class-settings.php';
require_once PRAISONAI_DIAGRAM_DIR . 'includes/class-assets.php';
require_once PRAISONAI_DIAGRAM_DIR . 'includes/class-renderer.php';
require_once PRAISONAI_DIAGRAM_DIR . 'includes/class-shortcode.php';
require_once PRAISONAI_DIAGRAM_DIR . 'includes/class-block.php';

/**
 * Bootstrap the plugin.
 *
 * @return void
 */
function praisonai_diagram_init() {
	PraisonAI_Diagram_Settings::init();
	PraisonAI_Diagram_Assets::init();
	PraisonAI_Diagram_Shortcode::init();
	PraisonAI_Diagram_Block::init();
}
add_action( 'plugins_loaded', 'praisonai_diagram_init' );

/**
 * Add Settings link on the Plugins admin screen.
 *
 * @param array<int, string> $links Existing action links.
 * @return array<int, string>
 */
function praisonai_diagram_action_links( $links ) {
	$url           = admin_url( 'options-general.php?page=praisonai-diagram' );
	$settings_link = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'praisonai-diagram' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'praisonai_diagram_action_links' );
