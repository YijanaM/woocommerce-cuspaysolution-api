<?php

namespace CusPaySolution\Woocommerce\Translations;

if (!defined('ABSPATH')) {
    exit;
}

class StoreTranslations
{
    public array $ticketCheckout = [];
    public array $daviplataCheckout = [];
    public array $creditcardCheckout = [];
    public array $pseCheckout = [];
    public array $cuspayCheckout = [];
    public array $subscriptionCheckout = [];
    public array $buyerRefusedMessages = [];
    public array $commonMessages = [];

    /**
     * Translations constructor
     */
    public function __construct()
    {
        $this->setTicketCheckoutTranslations();
        $this->setDaviplataCheckoutTranslations();
        $this->setbuyerRefusedMessagesTranslations();
        $this->setCommonMessagesTranslations();
    }

    /**
     * Set checkout ticket translations
     *
     * @return void
     */
    private function setTicketCheckoutTranslations(): void
    {
        $this->ticketCheckout = [
            'message_error_amount'             => __('There was an error. Please try again in a few minutes.', 'woo-cuspay-api'),
            'test_mode_title'                  => __('Test Mode', 'woo-cuspay-api'),
            'test_mode_description'            => __('You can test the flow to generate an invoice, but you cannot finalize the payment.', 'woo-cuspay-api'),
            'test_mode_link_text'              => __('See the rules for the test mode.', 'woo-cuspay-api'),
            'input_name_label'                 => __('Name and lastname', 'woo-cuspay-api'),
            'input_name_helper'                => __('Holder name is required', 'woo-cuspay-api'),
            'input_email_label'                => __('Holder email', 'woo-cuspay-api'),
            'input_email_helper'               => __('Invalid email', 'woo-cuspay-api'),
            'input_address_label'              => __('Holder address', 'woo-cuspay-api'),
            'input_address_helper'             => __('Invalid adress', 'woo-cuspay-api'),
            'input_ind_phone_label'            => __('Holder cellphone', 'woo-cuspay-api'),
            'input_ind_phone_helper'           => __('Invalid cellphone', 'woo-cuspay-api'),
            'person_type_label'                => __('Type of person', 'woo-cuspay-api'),
            'input_document_label'             => __('Holder document', 'woo-cuspay-api'),
            'input_document_helper'            => __('Invalid document', 'woo-cuspay-api'),
            'input_country_label'              => __('Holder Country', 'woo-cuspay-api'),
            'input_country_helper'             => __('Invalid City', 'woo-cuspay-api'),
            'ticket_text_label'                => __('Select where you want to pay', 'woo-cuspay-api'),
            'input_table_button'               => __('more options', 'woo-cuspay-api'),
            'input_helper_label'               => __('Select a payment method', 'woo-cuspay-api'),
            'terms_and_conditions_label'       => __('I confirm and accept the', 'woo-cuspay-api'),
            'terms_and_conditions_description' => __(' of cuspay.', 'woo-cuspay-api'),
            'and_the' => __(' and the', 'woo-cuspay-api'),
            'personal_data_processing_link_text' => __(' Personal data processing policy', 'woo-cuspay-api'),
            'terms_and_conditions_link_text'   => __('Terms and conditions', 'woo-cuspay-api'),
            'success_message'                  => __('Approved transaction', 'woo-cuspay-api'),
            'pending_message'                  => __('Pending transaction', 'woo-cuspay-api'),
            'fail_message'                  => __('Transaction rejected', 'woo-cuspay-api'),
            'error_message'                    => __('Payment has failed', 'woo-cuspay-api'),
            'error_description'                => __('Please try again later.', 'woo-cuspay-api'),
            'payment_method'                   => __('payment method', 'woo-cuspay-api'),
            'dateandtime'                      => __('Date and time', 'woo-cuspay-api'),
            'response'                         => __('Response', 'woo-cuspay-api'),
            'totalValue'                       => __('Total value', 'woo-cuspay-api'),
            'description'                       => __('Description', 'woo-cuspay-api'),
            'reference'                       => __('Reference', 'woo-cuspay-api'),
            'purchase'                        => __('Purchase details', 'woo-cuspay-api'),
            'iPaddress'                       => __('IP address', 'woo-cuspay-api'),
            'receipt'                         => __('Receipt', 'woo-cuspay-api'),
            'authorization'                   => __('Authorization', 'woo-cuspay-api'),
            'paymentMethod'                   => __('Payment method', 'woo-cuspay-api'),
            'cuspay_refecence'                => __('cuspay Reference', 'woo-cuspay-api'),
            'customer_title'                   => __('Customer data', 'woo-cuspay-api'),
            'code'                   => __('Convention code', 'woo-cuspay-api'),
            'expirationDate'  => __('Expiration Date', 'woo-cuspay-api'),
            'ticket_header'  => __('Taking into account the payment date, go to the nearest earning point and indicate the following information:', 'woo-cuspay-api'),
            'ticket_footer'  => __('Collection in the name of cuspay.COM S.A.S.', 'woo-cuspay-api'),
            'donwload_text'  => __('Print or save', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set checkout ticket translations
     *
     * @return void
     */
    private function setDaviplataCheckoutTranslations(): void
    {
        $this->daviplataCheckout = [
            'message_error_amount'             => __('There was an error. Please try again in a few minutes.', 'woo-cuspay-api'),
            'test_mode_title'                  => __('Test Mode', 'woo-cuspay-api'),
            'test_mode_description'            => __('You can test the flow to generate an invoice, but you cannot finalize the payment.', 'woo-cuspay-api'),
            'test_mode_link_text'              => __('See the rules for the test mode.', 'woo-cuspay-api'),
            'input_name_label'                 => __('Name and lastname', 'woo-cuspay-api'),
            'input_name_helper'                => __('Holder name is required', 'woo-cuspay-api'),
            'input_email_label'                => __('Holder email', 'woo-cuspay-api'),
            'input_email_helper'               => __('Invalid email', 'woo-cuspay-api'),
            'input_address_label'              => __('Holder address', 'woo-cuspay-api'),
            'input_address_helper'             => __('Invalid adress', 'woo-cuspay-api'),
            'input_ind_phone_label'            => __('Holder cellphone', 'woo-cuspay-api'),
            'input_ind_phone_helper'           => __('Invalid cellphone', 'woo-cuspay-api'),
            'person_type_label'                => __('Type of person', 'woo-cuspay-api'),
            'input_document_label'             => __('Holder document', 'woo-cuspay-api'),
            'input_document_helper'            => __('Invalid document', 'woo-cuspay-api'),
            'input_country_label'              => __('Holder Country', 'woo-cuspay-api'),
            'input_country_helper'             => __('Invalid City', 'woo-cuspay-api'),
            'daviplata_text_label'                => __('Select where you want to pay', 'woo-cuspay-api'),
            'input_table_button'               => __('more options', 'woo-cuspay-api'),
            'input_helper_label'               => __('Select a payment method', 'woo-cuspay-api'),
            'terms_and_conditions_label'       => __('I confirm and accept the', 'woo-cuspay-api'),
            'terms_and_conditions_description' => __(' of cuspay.', 'woo-cuspay-api'),
            'terms_and_conditions_link_text'   => __('Terms and conditions', 'woo-cuspay-api'),
            'and_the' => __(' and the', 'woo-cuspay-api'),
            'personal_data_processing_link_text'                   => __(' Personal data processing policy', 'woo-cuspay-api'),
            'success_message'                  => __('Approved transaction', 'woo-cuspay-api'),
            'pending_message'                  => __('Pending transaction', 'woo-cuspay-api'),
            'fail_message'                     => __('Transaction rejected', 'woo-cuspay-api'),
            'error_message'                    => __('Payment has failed', 'woo-cuspay-api'),
            'error_description'                => __('Please try again later.', 'woo-cuspay-api'),
            'payment_method'                   => __('Payment method', 'woo-cuspay-api'),
            'dateandtime'                      => __('Date and time', 'woo-cuspay-api'),
            'response'                         => __('Response', 'woo-cuspay-api'),
            'totalValue'                       => __('Total value', 'woo-cuspay-api'),
            'description'                       => __('Description', 'woo-cuspay-api'),
            'reference'                       => __('Reference', 'woo-cuspay-api'),
            'purchase'                        => __('Purchase details', 'woo-cuspay-api'),
            'iPaddress'                       => __('IP address', 'woo-cuspay-api'),
            'receipt'                         => __('Receipt', 'woo-cuspay-api'),
            'authorization'                   => __('Authorization', 'woo-cuspay-api'),
            'paymentMethod'                   => __('Payment method', 'woo-cuspay-api'),
            'cuspay_reference'                => __('cuspay Reference', 'woo-cuspay-api'),
            'customer_title'                   => __('Customer data', 'woo-cuspay-api'),
            'donwload_text'  => __('Print or save', 'woo-cuspay-api'),

        ];
    }


    /**
     * Set rejected payment messages translations for buyer
     *
     * @return void
     */
    private function setbuyerRefusedMessagesTranslations(): void
    {
        $this->buyerRefusedMessages = [
            'buyer_cc_rejected_call_for_authorize'          => __('<strong>Your bank needs you to authorize the payment</strong><br>Please call the telephone number on your card or pay with another method.', 'woo-cuspay-api'),
            'buyer_cc_rejected_high_risk'                   => __('<strong>For safety reasons, your payment was declined</strong><br>We recommended paying with your usual payment method and device for online purchases.', 'woo-cuspay-api'),
            'buyer_rejected_high_risk'                      => __('<strong>For safety reasons, your payment was declined</strong><br>We recommended paying with your usual payment method and device for online purchases.', 'woo-cuspay-api'),
            'buyer_cc_rejected_bad_filled_other'            => __('<strong>One or more card details were entered incorrecctly</strong><br>Please enter them again as they appear on the card to complete the payment.', 'woo-cuspay-api'),
            'buyer_cc_rejected_bad_filled_security_code'    => __('<strong>One or more card details were entered incorrecctly</strong><br>Please enter them again as they appear on the card to complete the payment.', 'woo-cuspay-api'),
            'buyer_cc_rejected_bad_filled_date'             => __('<strong>One or more card details were entered incorrecctly</strong><br>Please enter them again as they appear on the card to complete the payment.', 'woo-cuspay-api'),
            'buyer_cc_rejected_bad_filled_card_number'      => __('<strong>One or more card details were entered incorrecctly</strong><br>Please enter them again as they appear on the card to complete the payment.', 'woo-cuspay-api'),
            'buyer_cc_rejected_insufficient_amount'         => __('<strong>Your credit card has no available limit</strong><br>Please pay using another card or choose another payment method.', 'woo-cuspay-api'),
            'buyer_insufficient_amount'                     => __('<strong>Your debit card has insufficient founds</strong><br>Please pay using another card or choose another payment method.', 'woo-cuspay-api'),
            'buyer_cc_rejected_invalid_installments'        => __('<strong>Your card does not accept the number of installments selected</strong><br>Please choose a different number of installments or use a different payment method .', 'woo-cuspay-api'),
            'buyer_cc_rejected_card_disabled'               => __('<strong>You need to activate your card</strong><br>Please contact your bank by calling the number on the back of your card or choose another payment method.', 'woo-cuspay-api'),
            'buyer_cc_rejected_max_attempts'                => __('<strong>You reached the limit of payment attempts with this card</strong><br>Please pay using another card or choose another payment method.', 'woo-cuspay-api'),
            'buyer_cc_rejected_duplicated_payment'          => __('<strong>Your payment was declined because you already paid for this purchase</strong><br>Check your card transactions to verify it.', 'woo-cuspay-api'),
            'buyer_bank_error'                              => __('<strong>The card issuing bank declined the payment</strong><br>We recommended paying with another payment method or contact your bank.', 'woo-cuspay-api'),
            'buyer_cc_rejected_other_reason'                => __('<strong>The card issuing bank declined the payment</strong><br>We recommended paying with another payment method or contact your bank.', 'woo-cuspay-api'),
            'buyer_rejected_by_bank'                        => __('<strong>The card issuing bank declined the payment</strong><br>We recommended paying with another payment method or contact your bank.', 'woo-cuspay-api'),
            'buyer_cc_rejected_blacklist'                   => __('<strong>For safety reasons, the card issuing bank declined the payment</strong><br>We recommended paying with your usual payment method and device for online purchases.', 'woo-cuspay-api'),
            'buyer_default'                                 => __('<strong>Your payment was declined because something went wrong</strong><br>We recommended trying again or paying with another method.', 'woo-cuspay-api'),
        ];
    }

    /**
     * Set common messages translations
     *
     * @return void
     */
    private function setCommonMessagesTranslations(): void
    {
        $this->commonMessages = [
            'cho_default_error'                        => __('A problem was occurred when processing your payment. Please, try again.', 'woo-cuspay-api'),
            'cho_form_error'                           => __('A problem was occurred when processing your payment. Are you sure you have correctly filled all information in the checkout form?', 'woo-cuspay-api'),
            'cho_see_order_form'                       => __('See your order form', 'woo-cuspay-api'),
            'cho_payment_declined'                     => __('Your payment was declined. You can try again.', 'woo-cuspay-api'),
            'cho_button_try_again'                     => __('Click to try again', 'woo-cuspay-api'),
            'cho_accredited'                           => __('That\'s it, payment accepted!', 'woo-cuspay-api'),
            'cho_pending_contingency'                  => __('We are processing your payment. In less than an hour we will send you the result by email.', 'woo-cuspay-api'),
            'cho_pending_review_manual'                => __('We are processing your payment. In less than 2 days we will send you by email if the payment has been approved or if additional information is needed.', 'woo-cuspay-api'),
            'cho_cc_rejected_bad_filled_card_number'   => __('Check the card number.', 'woo-cuspay-api'),
            'cho_cc_rejected_bad_filled_date'          => __('Check the expiration date.', 'woo-cuspay-api'),
            'cho_cc_rejected_bad_filled_other'         => __('Check the information provided.', 'woo-cuspay-api'),
            'cho_cc_rejected_bad_filled_security_code' => __('Check the informed security code.', 'woo-cuspay-api'),
            'cho_cc_rejected_card_error'               => __('Your payment cannot be processed.', 'woo-cuspay-api'),
            'cho_cc_rejected_blacklist'                => __('Your payment cannot be processed.', 'woo-cuspay-api'),
            'cho_cc_rejected_call_for_authorize'       => __('You must authorize payments for your orders.', 'woo-cuspay-api'),
            'cho_cc_rejected_card_disabled'            => __('Contact your card issuer to activate it. The phone is on the back of your card.', 'woo-cuspay-api'),
            'cho_cc_rejected_duplicated_payment'       => __('You have already made a payment of this amount. If you have to pay again, use another card or other method of payment.', 'woo-cuspay-api'),
            'cho_cc_rejected_high_risk'                => __('Your payment was declined. Please select another payment method. It is recommended in cash.', 'woo-cuspay-api'),
            'cho_cc_rejected_insufficient_amount'      => __('Your payment does not have sufficient funds.', 'woo-cuspay-api'),
            'cho_cc_rejected_invalid_installments'     => __('Payment cannot process the selected fee.', 'woo-cuspay-api'),
            'cho_cc_rejected_max_attempts'             => __('You have reached the limit of allowed attempts. Choose another card or other payment method.', 'woo-cuspay-api'),
            'invalid_users'                            => __('<strong>Invalid transaction attempt</strong><br>You are trying to perform a productive transaction using test credentials, or test transaction using productive credentials. Please ensure that you are using the correct environment settings for the desired action.', 'woo-cuspay-api'),
            'invalid_operators'                        => __('<strong>Invalid transaction attempt</strong><br>It is not possible to pay with the email address entered. Please enter another e-mail address.', 'woo-cuspay-api'),
            'cho_default'                              => __('This payment method cannot process your payment.', 'woo-cuspay-api'),
        ];
    }
}