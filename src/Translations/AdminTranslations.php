<?php

namespace CusPaySolution\Woocommerce\Translations;

if (!defined('ABSPATH')) {
    exit;
}

class AdminTranslations
{

    public array $notices = [];

    public array $plugin = [];
    public array $headerSettings = [];
    public array $credentialsSettings = [];
    public array $gatewaysSettings = [];
    public array $testModeSettings = [];
    public array $updateCredentials = [];
    public array $configurationTips = [];
    public array $ticketGatewaySettings = [];
    public array $daviplataGatewaySettings = [];
    public array $creditcardGatewaySettings = [];
    public array $pseGatewaySettings = [];
    public array $checkoutGatewaySettings = [];
    public array $subscriptionGatewaySettings = [];
    public array $statusSync = [];

    /**
     * Translations constructor
     */
    public function __construct()
    {
        $this->setNoticesTranslations();
        $this->setPluginSettingsTranslations();
        $this->setHeaderSettingsTranslations();
        $this->setCredentialsSettingsTranslations();
        $this->setGatewaysSettingsTranslations();
        $this->setTestModeSettingsTranslations();
        $this->setUpdateCredentialsTranslations();
        $this->setConfigurationTipsTranslations();
        $this->setTicketGatewaySettingsTranslations();
        $this->setDaviplataGatewaySettingsTranslations();
        $this->setStatusSyncTranslations();
    }


    /**
     * Set notices translations
     *
     * @return void
     */
    private function setNoticesTranslations(): void
    {
        $missWoocommerce = sprintf(
            __('The CusPaySolution module needs an active version of %s in order to work!', 'woo-cuspay-api'),
            '<a target="_blank" href="https://wordpress.org/extend/plugins/woocommerce/">WooCommerce</a>'
        );

        $this->notices = [
            'miss_woocommerce'          => $missWoocommerce,
            'php_wrong_version'         => __('CusPaySolution payments for WooCommerce requires PHP version 7.4 or later. Please update your PHP version.', 'woo-cuspay-api'),
            'missing_curl'              => __('CusPaySolution Error: PHP Extension CURL is not installed.', 'woo-cuspay-api'),
            'missing_gd_extensions'     => __('CusPaySolution Error: PHP Extension GD is not installed. Installation of GD extension is required to send QR Code Pix by email.', 'woo-cuspay-api'),
            'activate_woocommerce'      => __('Activate WooCommerce', 'woo-cuspay-api'),
            'install_woocommerce'       => __('Install WooCommerce', 'woo-cuspay-api'),
            'see_woocommerce'           => __('See WooCommerce', 'woo-cuspay-api'),
            'dismissed_review_title'    => sprintf(__('%s, help us improve the experience we offer', 'woo-cuspay-api'), wp_get_current_user()->display_name),
            'dismissed_review_subtitle' => __('Share your opinion with us so that we improve our product and offer the best payment solution.', 'woo-cuspay-api'),
            'dismissed_review_button'   => __('Rate the plugin', 'woo-cuspay-api'),
            'saved_cards_title'         => __('Enable payments via Sdk account', 'woo-cuspay-api'),
            'saved_cards_subtitle'      => __('When you enable this function, your customers pay faster using their Sdk accounts.</br>The approval rate of these payments in your store can be 25% higher compared to other payment methods.', 'woo-cuspay-api'),
            'saved_cards_button'        => __('Activate', 'woo-cuspay-api'),
            'missing_translation'       => __("Our plugin does not support the language you've chosen, so we've switched it to the English default. If you prefer, you can also select Spanish or Portuguese (Brazilian).", 'woo-cuspay-api'),
            'action_feedback_title'     => __('You activated Sdk’s plug-in', 'woo-cuspay-api'),
            'action_feedback_subtitle'  => __('Follow the instructions below to integrate your store with Sdk and start to sell.', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set plugin settings translations
     *
     * @return void
     */
    private function setPluginSettingsTranslations(): void
    {
        $this->plugin = [
            'set_plugin'     => __('Set plugin', 'woo-cuspay-api'),
            'payment_method' => __('Payment methods', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set headers settings translations
     *
     * @return void
     */
    private function setHeaderSettingsTranslations(): void
    {
        $titleHeader = sprintf(
            '<div class="ep-settings-header-title"><p class="ep-settings-header-title-welcome">%s</p><p class="ep-settings-header-title-welcome2">%s</p><p class="ep-settings-context">%s</p></div>',
            __('OPTIMIZE YOUR STORE WITH THE', 'woo-cuspay-api'),
            __('CusPaySolution PLUGIN', 'woo-cuspay-api'),
            __('Facilitate payments in your online store with the CusPaySolution plugin. With this integration, you will be able to offer your customers a fast, secure and frictionless payment experience.', 'woo-cuspay-api'),
        );

        $this->headerSettings = [
            'title_header'             => $titleHeader,
            'configuration'   => __('Configuration', 'woo-cuspay-api'),
        ];
    }
    /**
     * Set credentials settings translations
     *
     * @return void
     */
    private function setCredentialsSettingsTranslations(): void
    {
        $this->credentialsSettings = [
            'title_credentials'                 => __('1. Enter your credentials to integrate your store', 'woo-cuspay-api'),
            'title_credential'                  => __('Credentials', 'woo-cuspay-api'),
            'first_text_subtitle_credentials'   => __('To start selling, ', 'woo-cuspay-api'),
            'text_link_credentials'             => __('copy and paste your credentials ', 'woo-cuspay-api'),
            'second_text_subtitle_credentials'  => __('in the fields below. If you don’t have credentials yet, you’ll have to create them from this link.', 'woo-cuspay-api'),
            'p_cust_id'                         => __('ID', 'woo-cuspay-api'),
            'publicKey'                         => __('PUBLIC_KEY', 'woo-cuspay-api'),
            'private_key'                       => __('PRIVATE_KEY', 'woo-cuspay-api'),
            'p_key'                             => __('Q_KEY', 'woo-cuspay-api'),
            'placeholder_p_cust_id'             => __('Paste your ID here', 'woo-cuspay-api'),
            'placeholder_publicKey'             => __('Paste your PUBLIC_KEY here', 'woo-cuspay-api'),
            'placeholder_private_key'           => __('Paste your PRIVATE_KEY here', 'woo-cuspay-api'),
            'placeholder_p_key'                 => __('Paste your Q_KEY here', 'woo-cuspay-api'),
            'button_credentials'                => __('Save and continue', 'woo-cuspay-api'),
            'card_info_subtitle'                => __('You have to enter your production credentials to start selling.', 'woo-cuspay-api'),
            'card_info_button_text'             => __('Enter credentials', 'woo-cuspay-api'),
            'card_homolog_title'                => __('Activate your credentials to be able to sell', 'woo-cuspay-api'),
            'card_homolog_subtitle'             => __('Credentials are codes that you must enter to enable sales. Go below on Activate Credentials. On the next screen, use again the Activate Credentials button and fill in the fields with the requested information.', 'woo-cuspay-api'),
            'card_homolog_button_text'          => __('Activate credentials', 'woo-cuspay-api'),
        ];
    }


    /**
     * Set gateway settings translations
     *
     * @return void
     */
    private function setGatewaysSettingsTranslations(): void
    {
        $this->gatewaysSettings = [
            'title_payments'    => __('2. Activate and set up payment methods', 'woo-cuspay-api'),
            'subtitle_payments' => __('Select the payment method you want to appear in your store to activate and set it up.', 'woo-cuspay-api'),
            'settings_payment'  => __('Settings', 'woo-cuspay-api'),
            'button_payment'    => __('Save and continue', 'woo-cuspay-api'),
            'enabled'           => __('Enabled', 'woo-cuspay-api'),
            'disabled'          => __('Disabled', 'woo-cuspay-api'),
            'empty_credentials' => __('Configure your credentials to enable CusPaySolution payment methods.', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set test mode settings translations
     *
     * @return void
     */
    private function setTestModeSettingsTranslations(): void
    {
        $this->testModeSettings = [
            'title_test_mode'         => __('3. Test your store before you start to sell', 'woo-cuspay-api'),
            'badge_test'              => __('test', 'woo-cuspay-api'),
            'badge_mode'              => __('Production', 'woo-cuspay-api'),
            'subtitle_test_mode'      => __('Select “Test Mode” if you want to try the payment experience before you start to sell or “Sales Mode” (Production) to start now.', 'woo-cuspay-api'),
            'title_mode'              => __('Choose how you want to operate your store:', 'woo-cuspay-api'),
            'title_test'              => __('Test Mode', 'woo-cuspay-api'),
            'subtitle_test'           => __('Checkouts Test.', 'woo-cuspay-api'),
            'subtitle_test_link'      => __('Test Mode rules.', 'woo-cuspay-api'),
            'title_prod'              => __('Production Mode', 'woo-cuspay-api'),
            'subtitle_prod'           => __('Checkouts Production.', 'woo-cuspay-api'),
            'title_message_prod'      => __('payment methods in Production Mode', 'woo-cuspay-api'),
            'title_message_test'      => __('payment methods in Test Mode', 'woo-cuspay-api'),
            'subtitle_message_prod'   => __('The clients can make real purchases in your store.', 'woo-cuspay-api'),
            'button_test_mode'        => __('Save and continue', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set update credentials translations
     *
     * @return void
     */
    private function setUpdateCredentialsTranslations(): void
    {
        $this->updateCredentials = [
            'credentials_updated'              => __('Credentials were updated', 'woo-cuspay-api'),
            'no_test_mode_title'               => __('Your store has exited Test Mode and is making real sales in Production Mode.', 'woo-cuspay-api'),
            'no_test_mode_subtitle'            => __('To test the store, re-enter both test credentials.', 'woo-cuspay-api'),
            'invalid_credentials_title'        => __('Invalid credentials', 'woo-cuspay-api'),
            'invalid_credentials_subtitle'     => __('See our manual to learn', 'woo-cuspay-api'),
            'invalid_credentials_link_message' => __('how to enter the credentials the right way.', 'woo-cuspay-api'),
            'for_test_mode'                    => __(' for test mode', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set configuration tips translations
     *
     * @return void
     */
    private function setConfigurationTipsTranslations(): void
    {
        $this->configurationTips = [
            'valid_store_tips'         => __('Store business fields are valid', 'woo-cuspay-api'),
            'invalid_store_tips'       => __('Store business fields could not be validated', 'woo-cuspay-api'),
            'valid_payment_tips'       => __('At least one payment method is enabled', 'woo-cuspay-api'),
            'invalid_payment_tips'     => __('No payment method enabled', 'woo-cuspay-api'),
            'valid_credentials_tips'   => __('Credentials fields are valid', 'woo-cuspay-api'),
            'invalid_credentials_tips' => __('Credentials fields could not be validated', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set ticket settings translations
     *
     * @return void
     */
    private function setTicketGatewaySettingsTranslations(): void
    {
        $this->ticketGatewaySettings = [
            'gateway_title'                => __('Cash', 'woo-cuspay-api'),
            'gateway_description'          => __('Add the cash payment option directly in your store. Perfect for customers who prefer paying at physical locations, with no hassles or redirects.', 'woo-cuspay-api'),
            'method_title'                 => __('Checkout Cash', 'woo-cuspay-api'),
            'header_title'                 => __('Cash', 'woo-cuspay-api'),
            'header_description'           => __('With the Transparent Checkout, you can sell inside your store environment, without redirection and all the safety from CusPaySolution.', 'woo-cuspay-api'),
            'card_settings_title'                       => __('plugin general settings', 'woo-cuspay-api'),
            'card_settings_subtitle'                    => __('Set the deadlines and fees, test your store or access the Plugin manual.', 'woo-cuspay-api'),
            'card_settings_button_text'                 => __('Back to Settings', 'woo-cuspay-api'),
            'enabled_title'                => __('Enable the Checkout', 'woo-cuspay-api'),
            'enabled_subtitle'             => __('By disabling it, you will disable all cash payments from CusPaySolution Transparent Checkout.', 'woo-cuspay-api'),
            'enabled_enabled'              => __('The payment method is <b>enabled</b>.', 'woo-cuspay-api'),
            'enabled_disabled'             => __('The payment method is <b>disabled</b>.', 'woo-cuspay-api'),
            'title_title'                  => __('Title in the store Checkout', 'woo-cuspay-api'),
            'title_description'            => __('Change the display text in Checkout, maximum characters: 85', 'woo-cuspay-api'),
            'title_default'                => __('Invoice', 'woo-cuspay-api'),
            'title_desc_tip'               => __('The text inserted here will not be translated to other languages', 'woo-cuspay-api'),
            'date_expiration_title'        => __('Payment Due', 'woo-cuspay-api'),
            'date_expiration_description'  => __('In how many days will cash payments expire.', 'woo-cuspay-api'),
            'type_payments_title'          => __('Payment methods', 'woo-cuspay-api'),
            'type_payments_description'    => __('Enable the available payment methods', 'woo-cuspay-api'),
            'type_payments_desctip'        => __('Choose the available payment methods in your store.', 'woo-cuspay-api'),
            'type_payments_label'          => __('All payment methods', 'woo-cuspay-api'),
        ];
        $this->ticketGatewaySettings  = array_merge($this->ticketGatewaySettings, $this->setSupportLinkTranslations());
    }

    /**
     * Set ticket settings translations
     *
     * @return void
     */
    private function setDaviplataGatewaySettingsTranslations(): void
    {
        $this->daviplataGatewaySettings = [
            'gateway_title'                => __('DaviPlata', 'woo-cuspay-api'),
            'gateway_description'          => __('Add the DaviPlata payment option directly in your store. Perfect for customers who prefer paying at physical locations, with no hassles or redirects.', 'woo-cuspay-api'),
            'method_title'                 => __('Checkout DaviPlata', 'woo-cuspay-api'),
            'header_title'                 => __('DaviPlata', 'woo-cuspay-api'),
            'header_description'           => __('With the Transparent Checkout, you can sell inside your store environment, without redirection and all the safety from CusPaySolution.', 'woo-cuspay-api'),
            'card_settings_title'                       => __('plugin general settings', 'woo-cuspay-api'),
            'card_settings_subtitle'                    => __('Set the deadlines and fees, test your store or access the Plugin manual.', 'woo-cuspay-api'),
            'card_settings_button_text'                 => __('Back to Settings', 'woo-cuspay-api'),
            'enabled_title'                => __('Enable the Checkout', 'woo-cuspay-api'),
            'enabled_subtitle'             => __('By disabling it, you will disable DaviPlata payment from CusPaySolution Transparent Checkout.', 'woo-cuspay-api'),
            'enabled_enabled'              => __('The payment method is <b>enabled</b>.', 'woo-cuspay-api'),
            'enabled_disabled'             => __('The payment method is <b>disabled</b>.', 'woo-cuspay-api'),
            'title_title'                  => __('Title in the store Checkout', 'woo-cuspay-api'),
            'title_description'            => __('Change the display text in Checkout, maximum characters: 85', 'woo-cuspay-api'),
            'title_default'                => __('Invoice', 'woo-cuspay-api'),
            'title_desc_tip'               => __('The text inserted here will not be translated to other languages', 'woo-cuspay-api'),
        ];
        $this->daviplataGatewaySettings  = array_merge($this->daviplataGatewaySettings, $this->setSupportLinkTranslations());
    }


    /**
     * Set status sync metabox translations
     *
     * @return void
     */
    private function setStatusSyncTranslations(): void
    {
        $this->statusSync = [
            'metabox_title'                                    => __('Payment status on CusPaySolution', 'woo-cuspay-api'),
            'card_title'                                       => __('This is the payment status of your CusPaySolution Activities. To check the order status, please refer to Order details.', 'woo-cuspay-api'),
            'link_description_success'                         => __('View purchase details at CusPaySolution', 'woo-cuspay-api'),
            'sync_button_success'                              => __('Sync order status', 'woo-cuspay-api'),
            'link_description_pending'                         => __('View purchase details at CusPaySolution', 'woo-cuspay-api'),
            'sync_button_pending'                              => __('Sync order status', 'woo-cuspay-api'),
            'link_description_failure'                         => __('Consult the reasons for refusal', 'woo-cuspay-api'),
            'sync_button_failure'                              => __('Sync order status', 'woo-cuspay-api'),
            'alert_title_generic'                              => __('Something went wrong and the payment was declined', 'woo-cuspay-api'),
            'description_generic'                              => __('Please recommend you customer to try again or to pay with another payment method.', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set support link translations
     *
     * @return array with new translations
     */
    private function setSupportLinkTranslations(): array
    {
        return [
            'support_link_bold_text'        => __('Any questions?', 'woo-cuspay-api'),
            'support_link_text_before_link' => __('Please check the', 'woo-cuspay-api'),
            'support_link_text_with_link'   => __('FAQs', 'woo-cuspay-api'),
            'support_link_text_after_link'  => __('on the dev website.', 'woo-cuspay-api'),
        ];
    }
}
