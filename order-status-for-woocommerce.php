<?php
/*
Plugin Name: Order Status for WooCommerce
Plugin URI: https://wpfactory.com/item/order-status-for-woocommerce/
Description: Order statuses for WooCommerce.
Version: 1.0.0
Author: Algoritmika Ltd
Author URI: http://www.algoritmika.com
Text Domain: order-status-for-woocommerce
Domain Path: /langs
Copyright: © 2019 Algoritmika Ltd.
WC tested up to: 3.6
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Check if WooCommerce is active
$plugin = 'woocommerce/woocommerce.php';
if (
	! in_array( $plugin, apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) ) ) &&
	! ( is_multisite() && array_key_exists( $plugin, get_site_option( 'active_sitewide_plugins', array() ) ) )
) {
	return;
}

if ( 'order-status-for-woocommerce.php' === basename( __FILE__ ) ) {
	// Check if Pro is active, if so then return
	$plugin = 'order-status-for-woocommerce-pro/order-status-for-woocommerce-pro.php';
	if (
		in_array( $plugin, apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) ) ) ||
		( is_multisite() && array_key_exists( $plugin, get_site_option( 'active_sitewide_plugins', array() ) ) )
	) {
		return;
	}
}

if ( ! class_exists( 'WFWP_WC_Order_Status' ) ) :

/**
 * Main WFWP_WC_Order_Status Class
 *
 * @class   WFWP_WC_Order_Status
 * @version 1.0.0
 * @since   1.0.0
 */
final class WFWP_WC_Order_Status {

	/**
	 * Plugin version.
	 *
	 * @var   string
	 * @since 1.0.0
	 */
	public $version = '1.0.0';

	/**
	 * @var   WFWP_WC_Order_Status The single instance of the class
	 * @since 1.0.0
	 */
	protected static $_instance = null;

	/**
	 * Main WFWP_WC_Order_Status Instance
	 *
	 * Ensures only one instance of WFWP_WC_Order_Status is loaded or can be loaded.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @static
	 * @return  WFWP_WC_Order_Status - Main instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * WFWP_WC_Order_Status Constructor.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @access  public
	 */
	function __construct() {

		// Set up localisation
		load_plugin_textdomain( 'order-status-for-woocommerce', false, dirname( plugin_basename( __FILE__ ) ) . '/langs/' );

		// Include required files
		$this->includes();

		// Admin
		if ( is_admin() ) {
			$this->admin();
		}

	}

	/**
	 * action_links.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @param   mixed $links
	 * @return  array
	 */
	function action_links( $links ) {
		$custom_links = array();
		$custom_links[] = '<a href="' . admin_url( 'edit.php?post_type=wfwp_wc_order_status' ) . '">' . __( 'Settings', 'woocommerce' ) . '</a>';
		if ( 'order-status-for-woocommerce.php' === basename( __FILE__ ) ) {
			$custom_links[] = '<a target="_blank" href="https://wpfactory.com/item/order-status-for-woocommerce/">' .
				__( 'Unlock All', 'order-status-for-woocommerce' ) . '</a>';
		}
		return array_merge( $custom_links, $links );
	}

	/**
	 * includes.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function includes() {
		// Classes
		require_once( 'includes/classes/class-wfwp-wc-shop-order-status.php' );
		// Core
		$this->core = require_once( 'includes/class-wfwp-wc-order-status-core.php' );
	}

	/**
	 * admin.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function admin() {
		require_once( 'includes/admin/class-wfwp-wc-order-status-admin.php' );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'action_links' ) );
		// Version updated
		if ( get_option( 'wfwp_wc_order_status_version', '' ) !== $this->version ) {
			add_action( 'admin_init', array( $this, 'version_updated' ) );
		}
	}

	/**
	 * version_updated.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function version_updated() {
		update_option( 'wfwp_wc_order_status_version', $this->version );
	}

	/**
	 * plugin_url.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @return  string
	 */
	function plugin_url() {
		return untrailingslashit( plugin_dir_url( __FILE__ ) );
	}

	/**
	 * plugin_path.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @return  string
	 */
	function plugin_path() {
		return untrailingslashit( plugin_dir_path( __FILE__ ) );
	}

}

endif;

if ( ! function_exists( 'wfwp_wc_order_status' ) ) {
	/**
	 * Returns the main instance of WFWP_WC_Order_Status to prevent the need to use globals.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 * @return  WFWP_WC_Order_Status
	 */
	function wfwp_wc_order_status() {
		return WFWP_WC_Order_Status::instance();
	}
}

wfwp_wc_order_status();
