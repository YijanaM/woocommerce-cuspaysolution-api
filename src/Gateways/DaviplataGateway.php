<?php

namespace CusPaySolution\Woocommerce\Gateways;

use Exception;
use CusPaySolution\Woocommerce\Exceptions\InvalidCheckoutDataException;
use CusPaySolution\Woocommerce\Helpers\Form;
use WP_User;

use const Avifinfo\TRUNCATED;

if (!defined('ABSPATH')) {
    exit;
}

class DaviplataGateway extends AbstractGateway
{
    /**
     * ID
     *
     * @const
     */
    public const ID = 'woo-cuspay-daviplata';

    /**
     * @const
     */
    public const CHECKOUT_NAME = 'checkout-daviplata';

    /**
     * @const
     */
    public const WEBHOOK_API_NAME = 'WC_WooCusPaySolution_Daviplata_Gateway';

    /**
     * @const
     */
    public const LOG_SOURCE = 'CusPaySolution_DaviplataGateway';

    const CASH_ENTITIES = [
        [
            "id" => "EF",
            "name" => "efecty"
        ],
        [
            "id" => "GA",
            "name" => "gana"
        ],
        [
            "id" => "PR",
            "name" => "puntored"
        ],
        [
            "id" => "RS",
            "name" => "redservi"
        ],
        [
            "id" => "SR",
            "name" => "sured"
        ]
    ];

    /**
     * DaviplataGateway constructor
     * @throws Exception
     */
    public function __construct()
    {
        parent::__construct();

        $this->adminTranslations = $this->cuspay->adminTranslations->daviplataGatewaySettings;
        $this->storeTranslations = $this->cuspay->storeTranslations->daviplataCheckout;

        $this->id        = self::ID;
        //$this->icon      = $this->getCheckoutIcon();
        //$this->iconAdmin = $this->getCheckoutIcon(true);
        $this->title = $this->cuspay->storeConfig->getGatewayTitle($this, 'DaviPlata');

        $this->init_form_fields();
        $this->payment_scripts($this->id);

        $this->description        = $this->adminTranslations['gateway_description'];
        $this->method_title       = $this->adminTranslations['method_title'];
        $this->method_description = $this->description;

        $this->cuspay->hooks->gateway->registerUpdateOptions($this);
        $this->cuspay->hooks->gateway->registerGatewayTitle($this);
        $this->cuspay->hooks->gateway->registerThankYouPage($this->id, [$this, 'renderThankYouPage']);
        $this->cuspay->hooks->endpoints->registerApiEndpoint(self::WEBHOOK_API_NAME, [$this, 'webhook']);

    }

    /**
     * Get checkout name
     *
     * @return string
     */
    public function getCheckoutName(): string
    {
        return self::CHECKOUT_NAME;
    }


    /**
     * Init form fields for checkout configuration
     *
     * @return void
     */
    public function init_form_fields(): void
    {
        if ($this->addMissingCredentialsNoticeAsFormField()) {
            return;
        }

        parent::init_form_fields();

        $this->form_fields = array_merge($this->form_fields, [
            'config_header' => [
                'type'        => 'mp_config_title',
                'title'       => $this->adminTranslations['header_title'],
                'description' => $this->adminTranslations['header_description'],
            ],
            'card_homolog_validate' => $this->getHomologValidateNoticeOrHidden(),
            'card_settings'  => [
                'type'  => 'mp_card_info',
                'value' => [
                    'title'       => $this->adminTranslations['card_settings_title'],
                    'subtitle'    => $this->adminTranslations['card_settings_subtitle'],
                    'button_text' => $this->adminTranslations['card_settings_button_text'],
                    'button_url'  => admin_url('admin.php?page=cuspay-settings'),
                    'icon'        =>  $this->cuspay->hooks->gateway->getGatewayIcon('icon-info.png'),
                    'color_card'  => '',
                    'size_card'   => 'ep-card-body-size',
                    'target'      => '_self',
                ],
            ],
            'enabled' => [
                'type'         => 'mp_toggle_switch',
                'title'        => $this->adminTranslations['enabled_title'],
                'subtitle'     => $this->adminTranslations['enabled_subtitle'],
                'default'      => 'no',
                'descriptions' => [
                    'enabled'  => $this->adminTranslations['enabled_enabled'],
                    'disabled' => $this->adminTranslations['enabled_disabled'],
                ],
            ],
            // 'title' => [
            //     'type'        => 'text',
            //     'title'       => $this->adminTranslations['title_title'],
            //     'description' => $this->adminTranslations['title_description'],
            //     'default'     => $this->adminTranslations['title_default'],
            //     'desc_tip'    => $this->adminTranslations['title_desc_tip'],
            //     'class'       => 'limit-title-max-length',
            // ],
        ]);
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
        parent::payment_scripts($gatewaySection);

        if ($this->canCheckoutLoadScriptsAndStyles()) {
            $this->registerCheckoutScripts();
        }
    }

    /**
     * Register checkout scripts
     *
     * @return void
     */
    public function registerCheckoutScripts(): void
    {
        parent::registerCheckoutScripts();

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_daviplata_page',
            $this->cuspay->helpers->url->getJsAsset('checkouts/daviplata/ep-daviplata-page')
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_daviplata_elements',
            $this->cuspay->helpers->url->getJsAsset('checkouts/daviplata/ep-daviplata-elements')
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_daviplata_checkout',
            $this->cuspay->helpers->url->getJsAsset('checkouts/daviplata/ep-daviplata-checkout'),
            [
                'site_id' => '',
            ]
        );
    }

    /**
     * Render gateway checkout template
     *
     * @return void
     */
    public function payment_fields(): void
    {
        $this->cuspay->hooks->template->getWoocommerceTemplate(
            'public/checkout/daviplata-checkout.php',
            $this->getPaymentFieldsParams()
        );
    }

    /**
     * Get Payment Fields params
     *
     * @return array
     *
     * @codeCoverageIgnore
     */
    public function getPaymentFieldsParams(): array
    {
        if (strpos($this->storeTranslations['input_country_helper'], "Ciudad") !== false) {
            $city = "Ciudad";
        } else {
            $city = "City";
        }
        return [
            'test_mode'                        => $this->cuspay->storeConfig->isTestMode(),
            'test_mode_title'                  => $this->storeTranslations['test_mode_title'],
            'test_mode_description'            => $this->storeTranslations['test_mode_description'],
            'test_mode_link_text'              => $this->storeTranslations['test_mode_link_text'],
            //'test_mode_link_src'               => $this->links['docs_integration_test'],
            'input_name_label'                 => $this->storeTranslations['input_name_label'],
            'input_name_helper'                => $this->storeTranslations['input_name_helper'],
            'input_email_label'                => $this->storeTranslations['input_email_label'],
            'input_email_helper'               => $this->storeTranslations['input_email_helper'],
            'input_address_label'              => $this->storeTranslations['input_address_label'],
            'input_address_helper'             => $this->storeTranslations['input_address_helper'],
            'input_ind_phone_label'            => $this->storeTranslations['input_ind_phone_label'],
            'input_ind_phone_helper'           => $this->storeTranslations['input_ind_phone_helper'],
            'person_type_label'                => $this->storeTranslations['person_type_label'],
            'input_document_label'             => $this->storeTranslations['input_document_label'],
            'input_document_helper'            => $this->storeTranslations['input_document_helper'],
            'input_country_label'              => $this->storeTranslations['input_country_label'],
            'input_country_helper'             => $this->storeTranslations['input_country_helper'],
            'daviplata_text_label'                => $this->storeTranslations['daviplata_text_label'],
            'input_table_button'               => $this->storeTranslations['input_table_button'],
            'payment_methods'                  => [],
            'input_helper_label'               => $this->storeTranslations['input_helper_label'],
            'terms_and_conditions_label'       => $this->storeTranslations['terms_and_conditions_label'],
            'terms_and_conditions_description' => $this->storeTranslations['terms_and_conditions_description'],
            'terms_and_conditions_link_text'   => $this->storeTranslations['terms_and_conditions_link_text'],
            'terms_and_conditions_link_src'    => 'https://cuspay.com/terminos-y-condiciones-generales/',
            'personal_data_processing_link_text'    => $this->storeTranslations['personal_data_processing_link_text'],
            'and_the'   => $this->storeTranslations['and_the'],
            'personal_data_processing_link_src'    => 'https://cuspay.com/tratamiento-de-datos/',
            'site_id'                          => '',
            'city'                          => $city,
            'customer_title'              => $this->storeTranslations['customer_title'],
            'logo' =>       $this->cuspay->hooks->gateway->getGatewayIcon('logo-checkout.png'),
            'icon_warning' =>       $this->cuspay->hooks->gateway->getGatewayIcon('warning.png'),
        ];
    }

    /**
     * Process payment and create woocommerce order
     *
     * @param $order_id
     *
     * @return array
     */
    public function process_payment($order_id): array
    {
        $order = wc_get_order($order_id);

        try {
            $checkout = $this->getCheckoutCusPaySolutionDaviplata($order);

            parent::process_payment($order_id);
            $cellphoneType = $checkout['cellphonetype'] ?? $checkout['cellphoneType'];
            if (
                !empty($cellphoneType)
            ) {
                $checkout['cellphonetype'] = $cellphoneType;
                $redirect_url = get_site_url() . "/";
                $redirect_url = add_query_arg('wc-api', self::WEBHOOK_API_NAME, $redirect_url);
                $redirect_url = add_query_arg('order_id', $order_id, $redirect_url);
                $confirm_url = $redirect_url . '&confirmation=1';
                $checkout['confirm_url'] = $confirm_url;
                $checkout['response_url'] = $order->get_checkout_order_received_url();
                $payment_method_id = $checkout["payment_method_id"] ?? $checkout[""]["payment_method_id"];
                $key = array_search($payment_method_id, array_column(self::CASH_ENTITIES, 'name'));
                $checkout['paymentMethod'] = self::CASH_ENTITIES[$key]['id'];
                $descripcionParts = array();
                $getCheckoutValues = $this->getCheckoutValues($order);
                $iva = $getCheckoutValues['iva'];
                $ico = $getCheckoutValues['ico'];
                $base_tax = $getCheckoutValues['base_tax'];
                foreach ($order->get_items() as $product) {
                    $clearData = str_replace('_', ' ', $this->string_sanitize($product['name']));
                    $descripcionParts[] = $clearData;
                }

                $descripcion = implode(' - ', $descripcionParts);
                $currency = strtolower(get_woocommerce_currency());
                //$basedCountry = WC()->countries->get_base_country();
                $basedCountry = 'CO';
                $confirm_url = $checkout["confirm_url"];
                $response_url = $checkout["response_url"];
                $customerName = $checkout["name"]??$checkout[""]["name"];
                $explodeName = explode(" ", $customerName);
                $name = $explodeName[0];
                $lastName = $explodeName[1];

                $person_type= 'PN';
                $holder_address=$order->get_billing_address_1();
                $doc_type= $checkout["identificationtype"]??$checkout["identificationType"]??$checkout["documentType"];
                $doc_number= $checkout["doc_number"]??$checkout[""]["doc_number"]??$checkout["document"]??$_POST['docNumberError']??$_POST['identificationTypeError'];
                $email= $checkout["email"]??$checkout[""]["email"];
                $cellphonetype= $checkout["cellphonetype"]??$checkout[""]["cellphonetype"];
                $cellphone = $_POST["cellphone"]??$checkout["cellphone"]??$checkout[""]["cellphone"];
                $cellphonetypeIn = explode("+", $cellphonetype)[1];
                $city = WC()->countries->get_base_city() !='' ? WC()->countries->get_base_city():$order->get_shipping_city();
                $response = array(
                    "invoice" => (string)$order->get_id(),
                    "description" => $descripcion,
                    "value" =>(string)$order->get_total(),
                    "tax" => (string)$iva,
                    "taxBase" => (string)$base_tax,
                    "currency" => strtoupper($currency),
                    "type_person" => $person_type=='PN'?"0":"1",
                    "address" => $holder_address,
                    "docType" => $doc_type,
                    "document" => $doc_number,
                    "name" => $name,
                    "lastName" => $lastName,
                    "email" => $email,
                    "country" => $basedCountry,
                    "indCountry" => $cellphonetypeIn,
                    "city" => $city,
                    "phone" => $cellphone,
                    "urlResponse" => $response_url,
                    "urlConfirmation" => $confirm_url,
                    "methodConfirmation" => "POST",
                );
                if (true) {
                    $this->cuspay->orderMetadata->updatePaymentsOrderMetadata($order, [$order_id]);
                    $response['urlPayment'] = 'https://cuspaysolution.co/daviplata?order_id=' . $order_id;
                    $this->cuspay->hooks->order->setDaviplataMetadata($order, $response);
                    $description = sprintf(
                        "cuspay: %s <a target='_blank' href='%s'>%s</a>",
                        $this->storeTranslations['congrats_title'],
                        $response['urlPayment'],
                        $this->storeTranslations['congrats_subtitle']
                    );
                    $this->cuspay->hooks->order->addOrderNote($order, $description, 1);
                    
                    $this->cuspay->orderMetadata->updatePaymentsOrderMetadata($order, [$order_id]);


                    $order->update_status("on-hold");
                    $this->cuspay->woocommerce->cart->empty_cart();
                    $urlReceived = $order->get_checkout_order_received_url();
                    $return = [
                        'result'   => 'success',
                        'redirect' =>  $urlReceived
                    ];
                    return $return;
                    
                } else {
                    $messageError = $response['message'] ?? $response['titleResponse'];
                    $errorMessage = "";
                    if (isset($response['data']['errors'])) {
                        $errors = $response['data']['errors'];
                        foreach ($errors as $error) {
                            $errorMessage = $error['errorMessage'] . "\n";
                        }
                    } elseif (isset($response['data']['error'])) {
                        $errores = $response['data']['error'];
                        foreach ($errores as $error) {
                            $errorMessage = $error['errorMessage'] . "\n";
                        }
                    } elseif (isset($response['data']['errores'])) {
                        $errores = $response['data']['errores'];
                        foreach ($errores as $error) {
                            $errorMessage = $error['errorMessage'] . "\n";
                        }
                    } elseif (isset($response['data']['error']['errores'])) {
                        $errores = $response['data']['error']['errores'];
                        foreach ($errores as $error) {
                            $errorMessage = $error['errorMessage'] . "\n";
                        }
                    }
                    $processReturnFailMessage = $messageError . " " . $errorMessage;
                    if (class_exists('WC_Logger')) {
                        $logger = wc_get_logger();
                        $logger->info("daviplata = >: " . json_encode($response) ." mensaje ".$processReturnFailMessage );
                        error_log('Respuesta inv��lida al obtener m��todos de pago');
                    }
                    return $this->returnFail($processReturnFailMessage, $order);
                }
                
            } else {
                throw new InvalidCheckoutDataException('exception : Unable to process payment on ' . __METHOD__);
            }
        } catch (\Exception $e) {
            return $this->processReturnFail(
                $e,
                $e->getMessage(),
                self::LOG_SOURCE,
                (array) $order,
                true
            );
        }
    }

     private function getCheckoutValues($order){
        $iva = 0;
        $ico = 0;

        foreach ($order->get_items('tax') as $item_id => $item) {
            $tax_label = trim(strtolower($item->get_label()));
            $tax_name = trim(strtolower($order->get_items_tax_classes()[0]));
            if ($tax_label == 'iva' || $tax_name == 'iva' ) {
                $iva = round($order->get_total_tax(), 2);
            }

            if ($tax_label == 'ico'|| $tax_name == 'ico') {
                $ico = round($order->get_total_tax(), 2);
            }
        }

        //$iva = $iva !== 0 ? $iva :$order->get_total_tax();
        //$base_tax = ($iva !== 0) ? ($order->get_total() - $order->get_total_tax()): (($ico !== 0) ? ($order->get_total() - $order->get_total_tax()): $order->get_subtotal() );
        $base_tax = $order->get_total() - $iva - $ico;

        return [
            "iva" => $iva,
            "ico" => $ico,
            "base_tax" => $base_tax,
            "total" => $order->get_total()
        ];

    }

    public function string_sanitize($string, $force_lowercase = true, $anal = false) {
        $strip = array("~", "`", "!", "@", "#", "$", "%", "^", "&", "*", "(", ")", "_", "=", "+", "[", "{", "]","}", "\\", "|", ":", "\"", "'", "&#8216;", "&#8217;", "&#8220;", "&#8221;", "&#8211;", "&#8212;","â€”", "â€“", "<", ">", "/", "?");
        $clean = trim(str_replace($strip, "", wp_strip_all_tags($string)));
        $clean = preg_replace('/\s+/', "_", $clean);
        $clean = ($anal) ? preg_replace("/[^a-zA-Z0-9]/", "", $clean) : $clean ;
        return $clean;
    }

    /**
     * Get checkout cuspay daviplata
     *
     * @param $order
     *
     * @return array
     */
    private function getCheckoutCusPaySolutionDaviplata($order): array
    {
        $checkout = [];

        if (isset($_POST['cuspay_daviplata'])) {
            $checkout = Form::sanitizedPostData('cuspay_daviplata');
            $this->cuspay->orderMetadata->markPaymentAsBlocks($order, "no");
        } else {
            $checkout = $this->processBlocksCheckoutData('cuspay_daviplata', Form::sanitizedPostData());
            $this->cuspay->orderMetadata->markPaymentAsBlocks($order, "yes");
        }

        return $checkout;
    }


    /**
     * Render thank you page
     *
     * @param $order_id
     */
    public function renderThankYouPage($order_id): void
    {
        
        $order        = wc_get_order($order_id);
        $transactionDetails  =  $this->cuspay->orderMetadata->getDaviplataTransactionDetailsMeta($order);
        $lastPaymentId  =  $this->cuspay->orderMetadata->getPaymentsIdMeta($order);
        $daviplata_data = json_decode($transactionDetails, true);
        $paymentInfo = json_decode(wp_json_encode($lastPaymentId), true);
        if (empty($paymentInfo) && empty($daviplata_data)) {
            return;
        }
                
        $this->cuspay->hooks->template->getWoocommerceTemplate(
            'public/order/order-received.php',
            [
                'print_daviplata_label'  => 'Pago pendiente de cusPaysolution',
                'print_daviplata_link'  => 'cusPaySolution',
                'transaction_details' => 'https://elemplo.com',
                'paymentInfo' => $daviplata_data,
                'mensaje' => 'Muchas gracias '. $daviplata_data['name'].' '. $daviplata_data['lastName'] . ' por tu compra, enviamos un mensaje de texto al celular'. $daviplata_data['phone'] . ' con el codigo OTP para finalizar la transacción',
            ]
        );
    }
}
