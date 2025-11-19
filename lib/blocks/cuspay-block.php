<?php
use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

/**
 * Dummy Payments Blocks integration
 *
 * @since 1.0.3
 */
final class CustomBlock extends AbstractPaymentMethodType {

	/**
	 * Payment method name/id/slug.
	 *
	 * @var string
	 */
	protected $name = 'cuspay';

	/**
	 * Initializes the payment method type.
	 */
	public function initialize() {
		$this->settings = get_option( 'woocommerce_cuspay_settings', array() );

	}

	/**
	 * Returns if this payment method should be active. If false, the scripts will not be enqueued.
	 *
	 * @return boolean
	 */
	public function is_active() {
		return $this->get_cuspay_option( 'enabled', 'cuspay' );
	}

	/**
	 * Returns an array of scripts/handles to be registered for this payment method.
	 *
	 * @return array
	 */
	public function get_payment_method_script_handles() {
		$script_path       = '/assets/js/frontend/blocks.js';
		$script_url        = untrailingslashit( plugins_url( '/', __FILE__ ) ) . $script_path;

		wp_register_script(
			'wc-cuspay-payments-blocks',
			$script_url,
            array(),
            '1.2.0',
			true
		);

		if ( function_exists( 'wp_set_script_translations' ) ) {
			//wp_set_script_translations( 'wc-cuspay-payments-blocks', 'woo-cuspay-gateway', plugin_abspath_cuspay() . 'languages/' );
		}

		return array( 'wc-cuspay-payments-blocks' );
	}

    public function get_cuspay_option( $option, $gateway ) {

        $options = get_option( 'woocommerce_' . $gateway . '_settings' );

        if ( ! empty( $options ) ) {
            $cuspay_options = maybe_unserialize( $options );
            if ( array_key_exists( $option, $cuspay_options ) ) {
                $option_value = $cuspay_options[ $option ];
                return $option_value;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


}
