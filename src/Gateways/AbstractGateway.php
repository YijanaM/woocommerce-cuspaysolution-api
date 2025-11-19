<?php

namespace CusPaySolution\Woocommerce\Gateways;

use CusPaySolution\Woocommerce\Helpers\Form;
use CusPaySolution\Woocommerce\Interfaces\CusPaySolutionGatewayInterface;
use CusPaySolution\Woocommerce\WoocommerceCusPaySolution;
use Exception;
use CusPaySolution\Woocommerce\Exceptions\RejectedPaymentException;
use WC_Payment_Gateway;

abstract class AbstractGateway extends WC_Payment_Gateway implements CusPaySolutionGatewayInterface
{
    public const ID = '';

    public const CHECKOUT_NAME = '';

    public const WEBHOOK_API_NAME = '';

    public const LOG_SOURCE = '';

    public array $adminTranslations;

    public array $storeTranslations;

    public WoocommerceCusPaySolution $cuspay;

    /**
     * Abstract Gateway constructor
     * @throws Exception
     */
    public function __construct()
    {
        global $cuspay;

        $this->cuspay = $cuspay;

        $this->has_fields = true;
        $this->supports   = [ 'products', 'refunds' ];
        $this->init_settings();
    }

    /**
     * Init form fields for checkout configuration
     *
     * @return void
     */
    public function init_form_fields(): void
    {
        $this->form_fields = [];
    }

    /**
     * Added gateway scripts
     *
     * @param string $gatewaySection
     *
     * @return void
     */
    public function payment_scripts(string $gatewaySection): void
    {

        if ($this->canAdminLoadScriptsAndStyles($gatewaySection)) {
            $this->registerAdminScripts();
        }
        if ($this->canCheckoutLoadScriptsAndStyles()) {
            $this->registerCheckoutScripts();
        }
    }

    /**
     * Check if admin scripts and styles can be loaded
     *
     * @param string $gatewaySection
     *
     * @return bool
     */
    public function canAdminLoadScriptsAndStyles(string $gatewaySection): bool
    {
        return $this->cuspay->hooks->admin->isAdmin() && ( $this->cuspay->helpers->url->validatePage('wc-settings') &&
                $this->cuspay->helpers->url->validateSection($gatewaySection)
            );
    }

    /**
     * Check if admin scripts and styles can be loaded
     *
     * @return bool
     */
    public function canCheckoutLoadScriptsAndStyles(): bool
    {
        return $this->cuspay->hooks->gateway->isEnabled($this) &&
            ! $this->cuspay->helpers->url->validateQueryVar('order-received');
    }

    /**
     * Register admin scripts
     *
     * @return void
     */
    public function registerAdminScripts()
    {
        $this->cuspay->hooks->scripts->registerAdminScript(
            'wc_cuspay_admin_components',
            $this->cuspay->helpers->url->getJsAsset('admin/ep-admin-configs')
        );

        $this->cuspay->hooks->scripts->registerAdminStyle(
            'wc_cuspay_admin_components',
            $this->cuspay->helpers->url->getCssAsset('admin/ep-admin-configs')
        );
    }

    /**
     * Register checkout scripts
     *
     * @return void
     */
    public function registerCheckoutScripts(): void
    {
        $public_key = $this->cuspay->sellerConfig->getCredentialsPublicKeyPayment();

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_checkout_crypto',
            $this->cuspay->helpers->url->getJsAsset('checkouts/creditcard/crypto-v3.1.2')
        );

      
        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_token_sdk',
            $this->cuspay->helpers->url->getJsAsset('checkouts/creditcard/library')
            //"https://cms.cuspay.co/js/library.js"
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_checkout_components',
            $this->cuspay->helpers->url->getJsAsset('checkouts/ep-plugins-components'),
            [
                'ep_json_url' => EP_PLUGIN_URL,
                'lang' => substr(get_locale(), 0, 2),
            ]
        );

        $this->cuspay->hooks->scripts->registerCheckoutStyle(
            'wc_cuspay_checkout_components',
            $this->cuspay->helpers->url->getCssAsset('checkouts/ep-plugins-components')
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_checkout_update',
            $this->cuspay->helpers->url->getJsAsset('checkouts/ep-checkout-update')
        );
        $script_detail_purchase = 'https://eks-cms-backend-platforms-service.cuspay.io/plugin/DetailPurchase.js';
        //$script_detail_purchase = 'https://multimedia-cuspay-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/DetailPurchase.js';
        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_thank_you_page',
            $script_detail_purchase
        );

        
    }

    /**
     * Render gateway checkout template
     *
     * @return void
     */
    public function payment_fields(): void
    {
    }

    /**
     * Validate gateway checkout form fields
     *
     * @return bool
     */
    public function validate_fields(): bool
    {
        return true;
    }

    /**
     * Process payment and create woocommerce order
     *
     * @param $order_id
     *
     * @return array
     * @throws Exception
     */
    public function process_payment($order_id): array
    {
        return [];
    }

    /**
     * Receive gateway webhook notifications
     *
     * @return void
     */
    public function webhook(): void
    {
        global $woocommerce;
       
    }



    /**
     * Verify if the gateway is available
     *
     * @return bool
     */
    public static function isAvailable(): bool
    {
        return true;
    }

    /**
     * If the seller is homologated, it returns an array of an empty $form_fields field.
     * If not, then return a notice to inform that the seller must be homologated to be able to sell.
     *
     * @return array
     */
    protected function getHomologValidateNoticeOrHidden(): array
    {
        if ($this->cuspay->sellerConfig->getHomologValidate()) {
            return [
                'type'  => 'title',
                'value' => '',
            ];
        }

        return [
            'type'  => 'mp_card_info',
            'value' => [
                'title'       => $this->cuspay->adminTranslations->credentialsSettings['card_homolog_title'],
                'subtitle'    => $this->cuspay->adminTranslations->credentialsSettings['card_homolog_subtitle'],
                'button_text' => $this->cuspay->adminTranslations->credentialsSettings['card_homolog_button_text'],
                'button_url'  => admin_url('admin.php?page=cuspay-settings'),
                'icon'        => 'https://multimedia.epayco.co/plugins-sdks/info.png',
                'color_card'  => '',
                'size_card'   => 'ep-card-body-payments-error',
                'target'      => '_blank',
            ]
        ];
    }


    /**
     * Add a "missing credentials" notice into the $form_fields array if there ir no credentials configured.
     * Returns true when the notice is added to the array, and false otherwise.
     *
     * @return bool
     */
    protected function addMissingCredentialsNoticeAsFormField(): bool
    {
        if (empty($this->cuspay->sellerConfig->getCredentialsPublicKeyPayment()) || empty($this->cuspay->sellerConfig->getCredentialsPrivateKeyPayment())) {
            $this->form_fields = [
                'card_info_validate' => [
                    'type'  => 'mp_card_info',
                    'value' => [
                        'title'       => '',
                        'subtitle'    => $this->cuspay->adminTranslations->credentialsSettings['card_info_subtitle'],
                        'button_text' => $this->cuspay->adminTranslations->credentialsSettings['card_info_button_text'],
                        'button_url'  => admin_url('admin.php?page=cuspay-settings'),
                        'icon'        => 'https://multimedia.epayco.co/plugins-sdks/info.png',
                        'color_card'  => 'ep-alert-color-error',
                        'size_card'   => 'ep-card-body-size',
                        'target'      => '_self',
                    ]
                ]
            ];

            return true;
        }

        return false;
    }

    /**
     * Process if result is fail
     *
     * @param Exception $e
     * @param string $message
     * @param string $source
     * @param array $context
     * @param bool $notice
     *
     * @return array
     */
    public function processReturnFail(Exception $e, string $message, string $source, array $context = [], bool $notice = false): array
    {

        $errorMessages = [
            "Invalid test user email" => $this->cuspay->storeTranslations->commonMessages['invalid_users'],
            "Invalid users involved" => $this->cuspay->storeTranslations->commonMessages['invalid_users'],
            "Invalid operators users involved" => $this->cuspay->storeTranslations->commonMessages['invalid_operators'],
            "exception" => $this->cuspay->storeTranslations->buyerRefusedMessages['buyer_default'],
            "400" => $this->cuspay->storeTranslations->buyerRefusedMessages['buyer_default'],
        ];

        foreach ($errorMessages as $keyword => $replacement) {
            if (strpos($message, $keyword) !== false) {
                $message = $replacement;
                break;
            }
        }

        if ($notice) {
            $this->cuspay->helpers->notices->storeNotice($message, 'error');
        }

        return [
            'result'   => 'fail',
            'redirect' => '',
            'message'  => $message,
        ];
    }

    /**
     * Handle With Rejectec Payment Status
     *
     * @param $response
     *
     */
    public function handleWithRejectPayment($response)
    {
        if ($response['status'] === 'rejected') {
            $statusDetail = $response['status_detail'];

            $errorMessage = $this->getRejectedPaymentErrorMessage($statusDetail);

            //throw new RejectedPaymentException($errorMessage);
        }
    }

    /**
     * Get payment rejected error message
     *
     * @param string $statusDetail statusDetail.
     *
     * @return string
     */
    public function getRejectedPaymentErrorMessage($statusDetail)
    {
        return $this->cuspay->storeTranslations->buyerRefusedMessages['buyer_' . $statusDetail] ??
            $this->cuspay->storeTranslations->buyerRefusedMessages['buyer_default'];
    }

    /**
     * Process if result is fail
     *
     * @param string $message
     * @param mixed $context
     *
     * @return array
     */
    public function returnFail(string $message, $context): array
    {
        wc_add_notice($message, 'error');
        if (version_compare(WOOCOMMERCE_VERSION, '2.1', '>=')) {
            $redirect = array(
                'result'   => 'fail',
                'message'  => $message,
                'redirect' => add_query_arg('order-pay', $context->get_id(), add_query_arg('key', $context->order_key, get_permalink(woocommerce_get_page_id('pay'))))
            );
        } else {
            $redirect = array(
                'result'   => 'fail',
                'message'  => $message,
                'redirect' => add_query_arg('order', $context->get_id(), add_query_arg('key', $context->order_key, get_permalink(woocommerce_get_page_id('pay'))))
            );
        }

        return $redirect;
    }

    /**
     * Process blocks checkout data
     *
     * @param $prefix
     * @param $postData
     *
     * @return array
     */
    public function processBlocksCheckoutData($prefix, $postData): array
    {
        $checkoutData = [];

        foreach ($postData as $key => $value) {
            if (strpos($key, $prefix) === 0) {
                $newKey                  = substr($key, strlen($prefix));
                $checkoutData[ $newKey ] = $value;
            }
        }

        return $checkoutData;
    }

    /**
     * Generate custom toggle switch component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_toggle_switch_html(string $key, array $settings): string
{
    // Forzar valor por defecto 'yes' si no hay valor guardado
    $value = $this->cuspay->hooks->options->getGatewayOption($this, $key, $settings['default'] ?? 'yes');
    if (empty($value)) {
        $value = 'yes';
    }
    return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
        'admin/components/toggle-switch.php',
        [
            'field_key'   => $this->get_field_key($key),
            'field_value' => $value,
            'settings'    => $settings,
        ]
    );
}

    /**
     * Generate custom toggle switch component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_checkbox_list_html(string $key, array $settings): string
    {

        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/checkbox-list.php',
            [
                'field_key' => $this->get_field_key($key),
                'settings'  => $settings,
            ]
        );
    }

    /**
     * Generate custom header component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_config_title_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/config-title.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }

    /**
     * Generating custom actionable input component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_actionable_input_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/actionable-input.php',
            [
                'field_key'          => $this->get_field_key($key),
                'field_key_checkbox' => $this->get_field_key($key . '_checkbox'),
                'field_value'        => $this->cuspay->hooks->options->getGatewayOption($this, $key),
                'enabled'            => $this->cuspay->hooks->options->getGatewayOption($this, $key . '_checkbox'),
                'custom_attributes'  => $this->get_custom_attribute_html($settings),
                'settings'           => $settings,
                'allowedHtmlTags'    => $this->cuspay->helpers->strings->getAllowedHtmlTags(),
            ]
        );
    }

    /**
     * Generating custom card info component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_card_info_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/card-info.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }

    /**
     * Generating custom preview component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_preview_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/preview.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }

    /**
     * Generating support link component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_support_link_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/support-link.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }

    /**
     * Generating tooltip selection component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_tooltip_selection_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/tooltip-selection.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }

    /**
     * Generating credits checkout example component
     *
     * @param string $key
     * @param array $settings
     *
     * @return string
     */
    public function generate_mp_credits_checkout_example_html(string $key, array $settings): string
    {
        return $this->cuspay->hooks->template->getWoocommerceTemplateHtml(
            'admin/components/credits-checkout-example.php',
            [
                'field_key'   => $this->get_field_key($key),
                'field_value' => null,
                'settings'    => $settings,
            ]
        );
    }



}