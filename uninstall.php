<?php
/**
 * Cleanup plugin data on uninstall.
 *
 * @package PraisonAI_Diagram
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'praisonai_diagram_settings' );
