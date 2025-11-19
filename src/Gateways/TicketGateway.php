<?php

namespace CusPaySolution\Woocommerce\Gateways;

use Exception;
use CusPaySolution\Woocommerce\Exceptions\InvalidCheckoutDataException;
use CusPaySolution\Woocommerce\Helpers\Form;
use WP_User;

if (!defined('ABSPATH')) {
    exit;
}

class TicketGateway extends AbstractGateway
{
    /**
     * ID
     *
     * @const
     */
    public const ID = 'woo-cuspay-ticket';

    /**
     * @const
     */
    public const CHECKOUT_NAME = 'checkout-ticket';

    /**
     * @const
     */
    public const WEBHOOK_API_NAME = 'WC_WooCusPaySolution_Ticket_Gateway';

    /**
     * @const
     */
    public const LOG_SOURCE = 'CusPaySolution_TicketGateway';

    const CASH_ENTITIES = [
        [
            "id" => "sured",
            "name" => "Su Red"
        ],
        [
            "id" => "efecty",
            "name" => "Efecty"
        ],
        [
            "id" => "gana",
            "name" => "Gana"
        ],
        [
            "id" => "puntored",
            "name" => "Punto Red"
        ],
        [
            "id" => "redservi",
            "name" => "Red Servi"
        ],

        [
            'id' => 'sured',
            'name' => 'Punto Red',
        ],

        [
            'id' => 'sured',
            'name' => 'Red Servicios del Cesar',
        ],
        [
            'id' => 'sured',
            'name' => 'Apuestas Cucuta 75',
        ],
        [
            'id' => 'sured',
            'name' => 'SuChance'
        ],
        [
            'id' => 'sured',
            'name' => 'La Perla'
        ],
        [
            'id' => 'sured',
            'name' => 'Jer'
        ],
        [
            'id' => 'sured',
            'name' => 'Paga Todo'
        ],
        [
            'id' => 'sured',
            'name' => 'Acertemos'
        ],
        [
            'id' => 'sured',
            'name'  => 'Gana Gana',
        ],
    ];

    /**
     * TicketGateway constructor
     * @throws Exception
     */
    public function __construct()
    {
        parent::__construct();

        $this->adminTranslations = $this->cuspay->adminTranslations->ticketGatewaySettings;
        $this->storeTranslations = $this->cuspay->storeTranslations->ticketCheckout;

        $this->id        = self::ID;
        //$this->icon      = $this->getCheckoutIcon();
        //$this->iconAdmin = $this->getCheckoutIcon(true);
        $defaultTitle = (substr(get_locale(), 0, 2) === 'es') ? 'Efectivo' : 'Cash';
        $this->title = $this->cuspay->storeConfig->getGatewayTitle($this, $defaultTitle);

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
            'type_payments'   => $this->generateExPaymentsFields(),
            /*'date_expiration' => [
                'title'       => $this->adminTranslations['date_expiration_title'],
                'type'        => 'number',
                'description' => $this->adminTranslations['date_expiration_description'],
                'default'     => EP_TICKET_DATE_EXPIRATION,
            ],*/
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
            'wc_cuspay_ticket_page',
            $this->cuspay->helpers->url->getJsAsset('checkouts/ticket/ep-ticket-page')
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_ticket_elements',
            $this->cuspay->helpers->url->getJsAsset('checkouts/ticket/ep-ticket-elements')
        );

        $this->cuspay->hooks->scripts->registerCheckoutScript(
            'wc_cuspay_ticket_checkout',
            $this->cuspay->helpers->url->getJsAsset('checkouts/ticket/ep-ticket-checkout'),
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
            'public/checkout/ticket-checkout.php',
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
            'ticket_text_label'                => $this->storeTranslations['ticket_text_label'],
            'input_table_button'               => $this->storeTranslations['input_table_button'],
            'payment_methods'                  => $this->getPaymentMethods(),
            'input_helper_label'               => $this->storeTranslations['input_helper_label'],
            'terms_and_conditions_label'       => $this->storeTranslations['terms_and_conditions_label'],
            'terms_and_conditions_description' => $this->storeTranslations['terms_and_conditions_description'],
            'terms_and_conditions_link_text'   => $this->storeTranslations['terms_and_conditions_link_text'],
            'and_the'   => $this->storeTranslations['and_the'],
            'terms_and_conditions_link_src'    => 'https://cuspay.com/terminos-y-condiciones-generales/',
            'personal_data_processing_link_text'    => $this->storeTranslations['personal_data_processing_link_text'],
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
            $checkout = $this->getCheckoutCusPaySolutionTicket($order);

            parent::process_payment($order_id);

            if (
                !empty($checkout['payment_method_id'])
            ) {
                $redirect_url = get_site_url() . "/";
                $redirect_url = add_query_arg('wc-api', self::WEBHOOK_API_NAME, $redirect_url);
                $redirect_url = add_query_arg('order_id', $order_id, $redirect_url);
                $confirm_url = $redirect_url . '&confirmation=1';
                $checkout['confirm_url'] = $confirm_url;
                $checkout['response_url'] = $order->get_checkout_order_received_url();
                //$checkout['date_expiration'] = $this->settings['date_expiration'];
                $checkout["date_expiration"] = '9';
                $payment_method_id = $checkout["payment_method_id"] ?? $checkout[""]["payment_method_id"];
                $key = array_search($payment_method_id, array_column(self::CASH_ENTITIES, 'name'));
                $checkout['paymentMethod'] = self::CASH_ENTITIES[$key]['id'];
                $response= [
                    'success' => true,
                    'data' => [
                        'transacction_id' => '123456',
                        'pin' => '654321',
                        'codigoproyecto' => 'project_001',
                        'fechaexpiracion' => '2024-12-31',
                        'estado' => 'Pendiente'
                    ]
                ];
                if (is_array($response) && $response['success']) {
                    $cuspayOrder = [
                        'transacction_id'  => $response['data']['transacction_id'],
                        'pin'  => $response['data']['pin'],
                        'codeProject'  => $response['data']['codigoproyecto'],
                        'expirationDate' => $response['data']['fechaexpiracion']
                    ];
                    $this->cuspay->orderMetadata->updatePaymentsOrderMetadata($order, $cuspayOrder);

                    if (in_array(strtolower($response['data']['estado']), ["pendiente", "pending","Pendiente"])) {
                        $order->update_status("on-hold");
                        $this->cuspay->woocommerce->cart->empty_cart();
                        $urlReceived = $order->get_checkout_order_received_url();
                        $return = [
                            'result'   => 'success',
                            'redirect' => $urlReceived,
                        ];
                        return $return;
                    }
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
                            $errorMessage = $error['errorMessage'] ?? $error['message']. "\n";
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
                        $logger->info("tocket = >: " . json_encode($response) ." mensaje ".$processReturnFailMessage );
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

    /**
     * Get checkout cuspay ticket
     *
     * @param $order
     *
     * @return array
     */
    private function getCheckoutCusPaySolutionTicket($order): array
    {
        $checkout = [];

        if (isset($_POST['cuspay_ticket'])) {
            $checkout = Form::sanitizedPostData('cuspay_ticket');
            $this->cuspay->orderMetadata->markPaymentAsBlocks($order, "no");
        } else {
            $checkout = $this->processBlocksCheckoutData('cuspay_ticket', Form::sanitizedPostData());
            $this->cuspay->orderMetadata->markPaymentAsBlocks($order, "yes");
        }

        return $checkout;
    }


    /**
     * Mount payment_methods field
     *
     * @return array
     */
    private function generateExPaymentsFields(): array
    {
        $paymentMethods = [
            [
                'id' => 'sured',
                'name' => 'Su Red',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Sured.png"
            ],
            [
                'id' => 'pagatodo',
                'name' => 'Paga Todo',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Pagatodo.png"
            ],
            [
                'id' => 'gana',
                'name' => 'Gana',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/gana.png"
            ],
            [
                'id' => 'acertemos',
                'name' => 'Acertemos',
                'status' => 'active',
                'secure_thumbnail' =>  "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Acertemos.png"
            ],
            [
                'id' => 'ganagana',
                'name' => 'Gana Gana',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Ganagana.png"
            ],
            [
                'id' => 'suchance',
                'name' => 'SuChance',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/SuChance.png"
            ],
            // [
            //     'id' => 'sured',
            //     'name' => 'Red de servicios',
            //     'status' => 'active',
            //     'secure_thumbnail' => $this->cuspay->hooks->gateway->getGatewayIcon('Reddeservicios.png')
            // ],
            [
                'id' => 'redservicioscesar',
                'name' => 'Red Servicios del Cesar',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Reddeservicios.png"
            ],
            // [
            //     'id' => 'sured',
            //     'name' => 'Apuestas cucuta',
            //     'status' => 'active',
            //     'secure_thumbnail' => $this->cuspay->hooks->gateway->getGatewayIcon('Apuestascucuta.png')
            // ],
            [
                'id' => 'apuestascucuta',
                'name' => 'Apuestas Cúcuta 75',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Apuestascucuta.png"
            ],
            [
                'id' => 'jer',
                'name' => 'Jer',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Jer.png"
            ],
            [
                'id' => 'laperla',
                'name' => 'La Perla',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Laperla.png"
            ],
            [
                'id' => 'efecty',
                'name' => 'Efecty',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Efecty.png"
            ],
            // [
            //     'id' => 'sured',
            //     'name' => 'Punto red',
            //     'status' => 'active',
            //     'secure_thumbnail' => $this->cuspay->hooks->gateway->getGatewayIcon('Puntored.png')
            // ],
            [
                'id' => 'puntored',
                'name' => 'Punto Red',
                'status' => 'active',
                'secure_thumbnail' =>  "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Puntored.png"
            ],
            [
                'id' => 'redservi',
                'name' => 'Red Servi',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Redservi.png"
            ]
        ];


        $payment_list = [
            'type'                 => 'mp_checkbox_list',
            'title'                => $this->adminTranslations['type_payments_title'],
            'description'          => $this->adminTranslations['type_payments_description'],
            'desc_tip'             => $this->adminTranslations['type_payments_desctip'],
            'payment_method_types' => [
                'ticket'           => [
                    'label'        => $this->adminTranslations['type_payments_label'],
                    'list'         => [],
                ],
            ],
        ];

        foreach ($paymentMethods as $paymentMethod) {
            $payment_list['payment_method_types']['ticket']['list'][] = [
                'id'        => $paymentMethod['id'],
                'type'      => 'checkbox',
                'field_key' => $this->get_field_key($paymentMethod['id']),
                'value'     => $this->cuspay->hooks->options->getGatewayOption($this, $paymentMethod['id'], 'yes'),
                'label'     =>  $paymentMethod['name'],
            ];
        }

        return $payment_list;
    }



    /**
     * Get cuspay Icon
     *
     * @param bool $adminVersion
     *
     * @return string
     */
    private function getCheckoutIcon(bool $adminVersion = false): string
    {
        $iconName = 'https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/new/efectivo.png';
        return $this->cuspay->hooks->gateway->getGatewayIcon($iconName . ($adminVersion ? '-admin' : ''));
    }

    /**
     * Get payment methods
     *
     * @return array
     */

      private function getPaymentMethods(): array
    {
        $ticketPaymentMethods = [
            [
                'id' => 'sured',
                'name' => 'Su Red',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Sured.png"
            ],
            [
                'id' => 'efecty',
                'name' => 'Efecty',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Efecty.png"
            ],
            [
                'id' => 'gana',
                'name' => 'Gana',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/gana.png"
            ],
            [
                'id' => 'puntored',
                'name' => 'Punto Red',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Puntored.png"
            ],
            [
                'id' => 'redservi',
                'name' => 'Red Servi',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Redservi.png"
            ],
            [
                'id' => 'redservicioscesar',
                'name' => 'Red Servicios del Cesar',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Reddeservicios.png"
            ],
            
            [
                'id' => 'apuestascucuta',
                'name' => 'Apuestas Cúcuta 75',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Apuestascucuta.png"
            ],
            [
                'id' => 'suchance',
                'name' => 'SuChance',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/SuChance.png"
            ],
            [
                'id' => 'laperla',
                'name' => 'La Perla',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Laperla.png"
            ],
            [
                'id' => 'jer',
                'name' => 'Jer',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Jer.png"
            ],
            [
                'id' => 'pagatodo',
                'name' => 'Paga Todo',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Pagatodo.png"
            ],
            [
                'id' => 'acertemos',
                'name' => 'Acertemos',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Acertemos.png"
            ],
            [
                'id' => 'ganagana',
                'name' => 'Gana Gana',
                'status' => 'active',
                'secure_thumbnail' => "https://multimedia-epayco-preprod.s3.us-east-1.amazonaws.com/plugins-sdks/cash/Ganagana.png"
            ],
        ];

        $order = [
            'Su Red',
            'Paga Todo',
            'Gana',
            'Acertemos',
            'Gana Gana',
            'SuChance',
            'Red Servicios del Cesar',
            'Apuestas Cúcuta 75',
            'Jer',
            'La Perla',
            'Efecty',
            'Punto Red',
            'Red Servi',
        ];

        $activePaymentMethods = [];
        if (!empty($ticketPaymentMethods)) {
            foreach ($ticketPaymentMethods as $ticketPaymentMethod) {
                if (
                    !isset($this->settings[$ticketPaymentMethod['id']]) ||
                    'yes' === $this->settings[$ticketPaymentMethod['id']]
                ) {
                    $activePaymentMethods[] = $ticketPaymentMethod;
                }
            }
        }

        // Ordenar según el array $order
        usort($activePaymentMethods, function ($a, $b) use ($order) {
            $posA = array_search($a['name'], $order);
            $posB = array_search($b['name'], $order);
            return $posA - $posB;
        });

        return $this->cuspay->helpers->paymentMethods->treatTicketPaymentMethods($activePaymentMethods);
    }



    /**
     * Render thank you page
     *
     * @param $order_id
     */
    public function renderThankYouPage($order_id): void
    {
        $order        = wc_get_order($order_id);
        // $transactionDetails  =  $this->cuspay->orderMetadata->getTicketTransactionDetailsMeta($order);
        $transactionDetails  =  $this->cuspay->orderMetadata->getPaymentsIdMeta($order);
        if (empty($transactionDetails)) {
            return;
        }

        $lastPaymentId  =  $this->cuspay->orderMetadata->getPaymentsIdMeta($order);
        $paymentInfo = json_decode(wp_json_encode($lastPaymentId), true);

        if (empty($paymentInfo)) {
            return;
        }
        if (is_string($paymentInfo)) {
            $paymentData = explode(', ', $paymentInfo);
            
            // Asignar valores por posición
            $transactionId = isset($paymentData[0]) ? trim($paymentData[0]) : 'N/A';
            $pin = isset($paymentData[1]) ? trim($paymentData[1]) : 'N/A';
            $codeProject = isset($paymentData[2]) ? trim($paymentData[2]) : 'N/A';
            $expirationDate = isset($paymentData[3]) ? trim($paymentData[3]) : 'N/A';
        } else {
            // Si es array (como guardas en updatePaymentsOrderMetadata)
            $transactionId = $paymentInfo['transacction_id'] ?? 'N/A';
            $pin = $paymentInfo['pin'] ?? 'N/A';
            $codeProject = $paymentInfo['codeProject'] ?? 'N/A';
            $expirationDate = $paymentInfo['expirationDate'] ?? 'N/A';
        }

        // Construir mensaje con los datos extraídos
        $mensaje = sprintf(
            'Solicitamos acercarse al punto de pago más cercano. Referencia de pago: %s, PIN: %s, Código proyecto: %s, Fecha de expiración: %s',
            $transactionId,
            $pin,
            $codeProject,
            $expirationDate
        );

        $this->cuspay->hooks->template->getWoocommerceTemplate(
            'public/order/order-received.php',
            [
                'print_daviplata_label'  => 'Pago pendiente de cusPaysolution',
                'print_daviplata_link'  => 'cusPaySolution',
                'transaction_details' => 'https://elemplo.com',
                'mensaje' => $mensaje,
            ]
        );
    }
}
