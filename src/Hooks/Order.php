<?php
namespace CusPaySolution\Woocommerce\Hooks;

use Exception;
use CusPaySolution\Woocommerce\Helpers\PaymentStatus;
use CusPaySolution\Woocommerce\Helpers\CurrentUser;
use CusPaySolution\Woocommerce\Order\OrderMetadata;
use CusPaySolution\Woocommerce\Hooks\Template;
use CusPaySolution\Woocommerce\Configs\Seller;
use CusPaySolution\Woocommerce\Configs\Store;
use CusPaySolution\Woocommerce\Helpers\Url;
use CusPaySolution\Woocommerce\Translations\AdminTranslations;
use CusPaySolution\Woocommerce\Translations\StoreTranslations;
use WC_Order;
use WP_Post;

if (!defined('ABSPATH')) {
    exit;
}

class Order
{

    private const NONCE_ID = 'EP_ORDER_NONCE';
    /**
     * Order constructor
     * @param Template $template
     * @param OrderMetadata $orderMetadata
     * @param AdminTranslations $adminTranslations
     * @param StoreTranslations $storeTranslations
     * @param Store $store
     * @param Seller $seller
     * @param Scripts $scripts
     * @param Url $url
     * @param Endpoints $endpoints
     * @param CurrentUser $currentUser
     */
     public function __construct(
        Template $template,
        OrderMetadata $orderMetadata,
        AdminTranslations $adminTranslations,
        StoreTranslations $storeTranslations,
        Store $store,
        Seller $seller,
        Scripts $scripts,
        Url $url,
        Endpoints $endpoints,
        CurrentUser $currentUser
     ){
         $this->template          = $template;
         $this->orderMetadata     = $orderMetadata;
         $this->adminTranslations = $adminTranslations;
         $this->storeTranslations = $storeTranslations;
         $this->store             = $store;
         $this->seller            = $seller;
         $this->scripts           = $scripts;
         $this->url               = $url;
         $this->endpoints         = $endpoints;
         $this->currentUser       = $currentUser;

         $this->registerSyncPendingStatusOrdersAction();

         $this->registerStatusSyncMetaBox();
     }


    /**
     * Set ticket metadata in the order
     *
     * @param WC_Order $order
     * @param $data
     *
     * @return void
     */
    public function setTicketMetadata(WC_Order $order, $data): void
    {
        $externalResourceUrl = $data['urlPayment'];
        $this->orderMetadata->setTicketTransactionDetailsData($order, $externalResourceUrl);
        $order->save();
    }

    /**
     * Set ticket metadata in the order
     *
     * @param WC_Order $order
     * @param $data
     *
     * @return void
     */
    public function setDaviplataMetadata(WC_Order $order, $data): void
    {
        $externalResourceUrl = wp_json_encode($data);
        $this->orderMetadata->setDaviplataTransactionDetailsData($order, $externalResourceUrl);
        $order->save();
    }

    /**
     * Registers the Status Sync Metabox
     */
    private function registerStatusSyncMetabox(): void
    {
        $this->registerMetaBox(function ($postOrOrderObject) {
            $order = ($postOrOrderObject instanceof WP_Post) ? wc_get_order($postOrOrderObject->ID) : $postOrOrderObject;

            if (!$order || !$this->getLastPaymentInfo($order)) {
                return;
            }

            $paymentMethod     = $this->orderMetadata->getUsedGatewayData($order);
            $isMpPaymentMethod = array_filter($this->store->getAvailablePaymentGateways(), function ($gateway) use ($paymentMethod) {
                return $gateway::ID === $paymentMethod || $gateway::WEBHOOK_API_NAME === $paymentMethod;
            });

            /*if (!$isMpPaymentMethod) {
                return;
            }*/

            $this->loadScripts($order);
            $cuspay_order = $this->getMetaboxData($order);
            if(!$cuspay_order){
                return;
            }

            $this->addMetaBox(
                'ep_payment_status_sync',
                $this->adminTranslations->statusSync['metabox_title'],
                'admin/order/payment-status-metabox-content.php',
                $this->getMetaboxData($order)
            );
        });
    }

    /**
     * Add a meta box to screen
     *
     * @param string $id
     * @param string $title
     * @param string $name
     * @param array $args
     *
     * @return void
     */
    public function addMetaBox(string $id, string $title, string $name, array $args): void
    {
        add_meta_box($id, $title, function () use ($name, $args) {
            $this->template->getWoocommerceTemplate($name, $args);
        });
    }

    /**
     * Load the Status Sync Metabox script and style
     *
     * @param WC_Order $order
     */
    private function loadScripts(WC_Order $order): void
    {
        $this->scripts->registerStoreScript(
            'mp_payment_status_sync',
            $this->url->getJsAsset('admin/order/payment-status-sync'),
            [
                'order_id' => $order->get_id(),
                'nonce' => self::generateNonce(self::NONCE_ID),
            ]
        );

        $this->scripts->registerStoreStyle(
            'mp_payment_status_sync',
            $this->url->getCssAsset('admin/order/payment-status-sync')
        );
    }

    /**
     * Register meta box addition on order page
     *
     * @param mixed $callback
     *
     * @return void
     */
    public function registerMetaBox($callback): void
    {
        add_action('add_meta_boxes_shop_order', $callback);
        add_action('add_meta_boxes_woocommerce_page_wc-orders', $callback);
    }

    /**
     * Get the data to be renreded on the Status Sync Metabox
     *
     * @param WC_Order $order
     *
     * @return array|bool
     */
    private function getMetaboxData(WC_Order $order)
    {
        $paymentInfo  = $this->getLastPaymentInfo($order);
        if(!$paymentInfo->success){
            return false;
        }
        $status = 'pending';
        $alert_title = '';
        $order_id=false;

        $status = $paymentInfo->data->status;
        $alert_title = $paymentInfo->data->status;
        $alert_description = $paymentInfo->data->response;
        $ref_payco = $paymentInfo->data->referenccuspay;
        $test = $paymentInfo->data->test == 1 ? 'Pruebas' : 'Producción';
        $transactionDateTime= $paymentInfo->data->transactionDate;
        $bank= $paymentInfo->data->bank;
        $authorization= $paymentInfo->data->authorization;
        $order_id = $paymentInfo->data->bill;

        if(!$order_id){
            return false;
        }
        $order = new WC_Order($order_id);
        $WooOrderstatus = $order->get_status();
        if($bank == 'DP' || $bank == 'DaviPlata'){
            $bodyRequest= [
                "filter"=>[
                    "referenceClient"=>$order_id
                ]
            ];
            $transactionDetails =  $this->sdk->transaction->get($bodyRequest, true, "POST");
            $transactionInfo = json_decode(wp_json_encode($transactionDetails), true);

            if (empty($transactionInfo)) {
                return;
            }

            if (is_array($transactionInfo)) {
                foreach ((array) $transactionInfo as $transaction) {
                    $daviplataTransactionData["data"] = $transaction;
                }
            }
            if(is_array($daviplataTransactionData['data'])){
                $transaciton = $daviplataTransactionData["data"];
            }elseif(is_array($transactionInfo)){
                    $transaciton = $transactionInfo["data"];
            }else{
                    return [];
            }
            //$transaciton = end($daviplataTransactionData["data"]);
            if (class_exists('WC_Logger')) {
                $logger = wc_get_logger();
                error_log("checkout_transacion".json_encode($transaciton));
                $logger->info("checkout_transacion".json_encode($transaciton));
            }
            $status = $transaciton['status'];
            $alert_title = $transaciton['status'];
            $alert_description = $transaciton['response'];
            $ref_payco = $transaciton['referenccuspay'];
            $test = intval($transaciton['test'])  == 1 ? 'Pruebas' : 'Producción';
            $transactionDateTime= $transaciton['transactionDate'];
            $bank= $transaciton['bank'];
            $authorization= $transaciton['authorization'];
        }

        switch ($status) {
            case 'Aceptada':
                $orderstatus = 'approved';
                break;
            case 'Pendiente':
                $orderstatus = 'pending';
                break;
            default:
                $orderstatus = 'rejected';
                break;
        }
        $paymentStatusType = PaymentStatus::getStatusType(strtolower($orderstatus));
        $upload_order=false;
        if($WooOrderstatus == 'on-hold'||$WooOrderstatus == 'cancelled' ||$WooOrderstatus == 'pending'){
            $upload_order=true;
        }

        $cardContent = PaymentStatus::getCardDescription(
            $this->adminTranslations->statusSync,
            'by_collector',
            false
        );

        $statusConfig = [
            'success' => [
                'img' => 'icons/icon-success',
                'color' => '#00A650',
                'link_description' => $this->adminTranslations->statusSync['link_description_success'],
                'sync_button_text' => $this->adminTranslations->statusSync['sync_button_success'],
                'update_status' => 'processing',
                'link' => 'https://cuspay.com'
            ],
            'pending' => [
                'img' => 'icons/icon-alert',
                'color' => '#f73',
                'link_description' => $this->adminTranslations->statusSync['link_description_pending'],
                'sync_button_text' => $this->adminTranslations->statusSync['sync_button_pending'],
                'update_status' => null,
                'link' => 'https://cuspay.com'
            ],
            'rejected' => [
                'img' => 'icons/icon-warning',
                'color' => '#F23D4F',
                'link_description' => $this->adminTranslations->statusSync['link_description_failure'],
                'sync_button_text' => $this->adminTranslations->statusSync['sync_button_failure'],
                'update_status' => 'cancelled',
                'link' => 'reasons_refusals'
            ],
            'refunded' => [
                'img' => 'icons/icon-warning',
                'color' => '#F23D4F',
                'link_description' => $this->adminTranslations->statusSync['link_description_failure'],
                'sync_button_text' => $this->adminTranslations->statusSync['sync_button_failure'],
                'update_status' => 'cancelled',
                'link' => 'reasons_refusals'
            ],
            'charged_back' => [
                'img' => 'icons/icon-warning',
                'color' => '#F23D4F',
                'link_description' => $this->adminTranslations->statusSync['link_description_failure'],
                'sync_button_text' => $this->adminTranslations->statusSync['sync_button_failure'],
                'update_status' => 'cancelled',
                'link' => 'reasons_refusals'
            ]
        ];

        if (isset($statusConfig[$paymentStatusType])) {
            $config = $statusConfig[$paymentStatusType];

            // Actualiza el estado del pedido si aplica
            if ($upload_order && !empty($config['update_status']) && $WooOrderstatus !== $config['update_status']) {
                $order->update_status($config['update_status']);
            }

            return [
                'card_title'        => $this->adminTranslations->statusSync['card_title'],
                'img_src'           => $this->url->getImageAsset($config['img']),
                'alert_title'       => $alert_title,
                'alert_description' => $alert_description,
                'link'              => $config['link'],
                'border_left_color' => $config['color'],
                'link_description'  => $config['link_description'],
                'sync_button_text'  => $config['sync_button_text'],
                'ref_payco'         => $ref_payco,
                'test'              => $test,
                'transactionDateTime' => $transactionDateTime,
                'bank'              => $bank,
                'authorization'     => $authorization,
                'ServiceType'       => 'API'
            ];
        }

        return [];

    }

    /**
     * Get the last order payment info
     *
     * @param WC_Order $order
     *
     * @return bool|AbstractCollection|AbstractEntity|object
     */
    private function getLastPaymentInfo(WC_Order $order)
    {
        try {
            $paymentsIds   = explode(',', $this->orderMetadata->getPaymentsIdMeta($order));
            $lastPaymentId = trim(end($paymentsIds));

            if (!$lastPaymentId) {
                return false;
            }
            $data = array(
                "filter" => array(
                    "referenccuspay" =>(string) $paymentsIds[0]),
                    "pagination" => ["page"=>1],
                    "success" =>true
            );
            return $this->sdk->transaction->get($data, true, "POST");
            //return false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Add order note
     *
     * @param WC_Order $order
     * @param string $description
     * @param int $isCustomerNote
     * @param bool $addedByUser
     *
     * @return void
     */
    public function addOrderNote(WC_Order $order, string $description, int $isCustomerNote = 0, bool $addedByUser = false)
    {
        $order->add_order_note($description, $isCustomerNote, $addedByUser);
    }

    /**
     * Generate wp_nonce
     *
     * @param string $id
     *
     * @return string
     */
    private static function generateNonce(string $id): string
    {
        $nonce = wp_create_nonce($id);

        if (!$nonce) {
            return '';
        }

        return $nonce;
    }

    /**
     * Register action that sync orders with pending status with corresponding status in cuspay
     *
     * @return void
     */
    public function registerSyncPendingStatusOrdersAction(): void
    {
        add_action('cuspay_sync_pending_status_order_action', function () {
            try {
                $orders = wc_get_orders(array(
                    'limit'      => -1,          // o fija un límite real
                    'status'     => 'on-hold',
                    'meta_key'   => $this->orderMetadata::PAYMENTS_IDS,
                    'meta_compare' => 'EXISTS',  // o '=' si filtras por valor

                ));
                $ref_payco_list = [];
                foreach ($orders as $order) {
                    $ref_payco = $this->syncOrderStatus($order);
                    if($ref_payco){
                        $ref_payco_list[] = $ref_payco;
                    }
                }

                if (is_array($ref_payco_list) && !empty($ref_payco_list))
                {
                    $token = $this->epyacoBerarToken();
                    if($token){
                        foreach ($ref_payco_list as $ref_payco) {
                            $this->getCusPaySolutionStatusOrder($ref_payco, $token);
                        }
                    }
                }


            } catch (\Exception $ex) {
                $error_message = "Unable to update batch of orders on action got error: {$ex->getMessage()}";

                if ( class_exists( 'WC_Logger' ) ) {
                    $logger = new \WC_Logger();
                    $logger->add( 'cuspay',$error_message);
                }

            }
        });
    }

    public function getCusPaySolutionStatusOrder($ref_payco,$token)
    {
        if($token){
            $headers = array(
                'Content-Type' => 'application/json',
                'Authorization' => "Bearer ".$token['token']
            );
            $public_key = $this->seller->getCredentialsPublicKeyPayment();
            $path = "transaction/response.json?ref_payco=".$ref_payco."&&public_key=".$public_key;
            $cuspay_status = $this->cuspay_realizar_llamada_api($path,[],$headers,false, 'GET');
            if($cuspay_status['success']){
                if (isset($cuspay_status['data']) && is_array($cuspay_status['data'])) {
                    $this->CusPaySolutionUploadOrderStatus($cuspay_status);
                }
            }

        }
    }

    public function CusPaySolutionUploadOrderStatus($cuspay_status)
    {
        $order_id = isset($cuspay_status['data']['x_extra1']) ? $cuspay_status['data']['x_extra1'] : null;
        $x_cod_transaction_state = isset($cuspay_status['data']['x_cod_transaction_state']) ? $cuspay_status['data']['x_cod_transaction_state'] : null;
        $x_ref_payco = isset($cuspay_status['data']['x_ref_payco']) ? $cuspay_status['data']['x_ref_payco'] : null;
        if ($order_id) {
            $order = wc_get_order($order_id);
            if ($order) {
                $orderStatus = $order->get_status();
                if ( class_exists( 'WC_Logger' ) ) {
                    $logger = new \WC_Logger();
                    $logger->add( 'cuspayUploadOrderStatus',"code". $x_cod_transaction_state." ref_payco". $x_ref_payco );
                }
                switch ($x_cod_transaction_state) {
                    case 1: {
                        $order->payment_complete($x_ref_payco);
                        $order->update_status('processing', 'La orden se ha completado automáticamente por la integración con cuspay.');
                        $order->add_order_note('cuspay.');
                    } break;
                    case 3:
                    case 7:
                        {
                            $orderStatus = "on-hold";
                            if($orderStatus !== $orderStatus){
                                $order->update_status($orderStatus,'La orden se ha completado automáticamente por la integración con cuspay.');
                                $order->add_order_note('cuspay.');
                            }
                        } break;
                    case 2:
                    case 4:
                    case 10:
                    case 11:{
                        if($orderStatus == 'pending' || $orderStatus == 'on-hold'){
                            $order->update_status('cancelled','La orden se ha completado automáticamente por la integración con cuspay.');
                            $order->add_order_note('cuspay.');
                        }
                    }break;
                }

            }
        }
    }

    public function syncOrderStatus(\WC_Order $order): string
    {
        $paymentsIds   = explode(',', $order->get_meta($this->orderMetadata::PAYMENTS_IDS));
        $lastPaymentId = trim(end($paymentsIds));
        if ($lastPaymentId) {
            return $lastPaymentId;
        }else{
            return false;
        }
    }

    public function epyacoBerarToken()
    {

        $publicKey = $this->seller->getCredentialsPublicKeyPayment();
        $privateKey = $this->seller->getCredentialsPrivateKeyPayment();

        if(!isset($_COOKIE[$publicKey])) {
            $token = base64_encode($publicKey.":".$privateKey);
            $bearer_token = $token;
            $cookie_value = $bearer_token;
            setcookie($publicKey, $cookie_value, time() + (60 * 14), "/");
        }else{
            $bearer_token = $_COOKIE[$publicKey];
        }

        $headers = array(
            'Content-Type' => 'application/json',
            'Authorization' => "Basic ".$bearer_token
        );
        return $this->cuspay_realizar_llamada_api("login",[],$headers);
    }

    public function cuspay_realizar_llamada_api($path, $data, $headers, $afify = true, $method = 'POST') {
        if($afify){
            $url = 'https://eks-apify-service.cuspay.io/'.$path;
        }else{
            $url = 'https://eks-rest-pagos-service.cuspay.io/restpagos/'.$path;
        }
        
        $response = wp_remote_post($url, array(
            'method'    => $method,
            'headers' => $headers,
            'data' => wp_json_encode($data),
            'timeout'   => 120,
        ));

        if (is_wp_error($response)) {
            $error_message = $response->get_error_message();
            error_log("Error al hacer la llamada a la API de cuspay: " . $error_message);
            return false;
        } else {
            $response_body = wp_remote_retrieve_body($response);
            $status_code = wp_remote_retrieve_response_code($response);

            if ($status_code == 200) {
                $data = json_decode($response_body, true);
                return $data;
            } else {
                error_log("Error en la respuesta de la API de cuspay, código de estado: " . $status_code);
                return false;
            }
        }
    }

}