<?php
/**
 * @since             1.0.0
 *
 * @wordpress-plugin
 * Plugin Name:       CusPaysolution
 * Description:       Plugin CusPaysolution.
 * Plugin URI: https://github.com/cuspay/-woocommerce-cuspay-api
 * Version:           1.0.0
 * Author: CusPaysolution
 * Author URI: https://cuspay.com/
 * Text Domain:     woo-cuspay-api
 * Domain Path:      /i18n/languages/
 * WC requires at least: 8.8.5
 * WC tested up to: 9.4.3
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * @package CusPaySolution
 *  License: GNU General Public License v3.0
 *  License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

defined('EP_PLUGIN_FILE') || define('EP_PLUGIN_FILE', __FILE__);


require_once dirname(__FILE__) . '/src/Startup.php';

if (!CusPaySolution\Woocommerce\Startup::available()) {
    return false;
}

require_once dirname(__FILE__) . '/vendor/autoload.php';

use Automattic\WooCommerce\Utilities\FeaturesUtil;
use CusPaySolution\Woocommerce\WoocommerceCusPaySolution;

add_action('before_woocommerce_init', function () {
    if (class_exists(FeaturesUtil::class)) {
        FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__);
    }

    if (class_exists(FeaturesUtil::class)) {
        FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__);
    }
});

if (!class_exists('WoocommerceCusPaySolution')) {
    $GLOBALS['cuspay'] = new WoocommerceCusPaySolution();
}

register_activation_hook(__FILE__, 'ep_register_activate');
register_deactivation_hook(__FILE__, 'ep_disable_plugin');
register_activation_hook(__FILE__, 'activate_cuspay_customer');
function ep_register_activate()
{
    update_option('_mp_execute_activate', 'yes');
}

function ep_disable_plugin(): void
{
    $GLOBALS['cuspay']->disablePlugin();
}

function activate_cuspay_customer()
{
    global $wpdb;
    $table_custpay_customer = $wpdb->prefix . 'cuspay_customer';
    $charset_collate = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    if ($wpdb->get_var("SHOW TABLES LIKE '$table_custpay_customer '") !== $table_custpay_customer) {
        $sql = "CREATE TABLE IF NOT  EXISTS $table_custpay_customer (
            id INT NOT NULL AUTO_INCREMENT,
            customer_id TEXT NULL,
            token_id TEXT NULL,
            email TEXT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";
        dbDelta($sql);
    }
}

