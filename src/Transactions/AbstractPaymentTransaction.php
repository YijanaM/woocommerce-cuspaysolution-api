<?php

namespace CusPaySolution\Woocommerce\Transactions;

use CusPaySolution\Woocommerce\Gateways\AbstractGateway;

abstract class AbstractPaymentTransaction extends AbstractTransaction
{
    /**
     * Payment Transaction constructor
     */
    public function __construct(AbstractGateway $gateway, ?\WC_Order $order, array $checkout)
    {
        parent::__construct($gateway, $order, $checkout);
    }

    /**
     * Create Payment
     *
     * @return string|array
     * @throws \Exception
     */
    public function createCashPayment($order_id, array $checkout)
    {
        $order = new \WC_Order($order_id);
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
        $basedCountry = WC()->countries->get_base_country()!='' ? WC()->countries->get_base_country():$order->get_shipping_country();
        //$basedCountry = $checkout["countryType"]??$checkout["countrytype"];
        $city = WC()->countries->get_base_city() !='' ? WC()->countries->get_base_city():$order->get_shipping_city();
        $myIp=$this->getCustomerIp();
        $confirm_url = $checkout["confirm_url"];
        $response_url = $checkout["confirm_url"];
        $end_date = gmdate( 'Y-m-d', strtotime( '+' . (int) $checkout['date_expiration'] . ' days' ) );
        $testMode = $this->cuspay->storeConfig->isTestMode()??false;
        $customerName = $checkout["name"]??$checkout[""]["name"];
        $explodeName = explode(" ", $customerName);
        $name = $explodeName[0];
        $lastName = $explodeName[1];
        //$person_type= $checkout["person_type"];
        $person_type= 'PN';
        //$holder_address= $checkout["address"];
        $holder_address=$order->get_billing_address_1();
        $doc_type= $checkout["identificationtype"]??$checkout["identificationType"]??$checkout["documentType"];
        $doc_number= $checkout["doc_number"]??$checkout["document"]??$checkout[""]["doc_number"]??$_POST['docNumberError']??$_POST['identificationTypeError'];
        $email= $checkout["email"];
        $cellphone= $checkout["cellphone"];
        //$cellphone=@$order->billing_phone??'0';
        return array(
            //"paymentMethod" => $checkout["paymentMethod"],
            "invoice" => (string)$order->get_id(),
            "description" => $descripcion,
            "value" =>(string)$order->get_total(),
            "tax" => (string)$iva,
            "ico" => (string)$ico,
            "tax_base" => (string)$base_tax,
            "currency" => $currency,
            "type_person" => $person_type=='PN'?"0":"1",
            "address" => $holder_address,
            "doc_type" => $doc_type,
            "doc_number" => $doc_number,
            "name" => $name,
            "last_name" => $lastName,
            "email" => $email,
            "country" => $basedCountry,
            "city" => $city,
            "cell_phone" => $cellphone,
            "end_date" => $end_date,
            "ip" => $myIp,
            "url_response" => $response_url,
            "url_confirmation" => $confirm_url,
            "metodoconfirmacion" => "POST",
            "extra1" => (string)$order->get_id(),
           /* "extras" => array(
                "extra1" => (string)$order->get_id(),
            ),*/
            "vtex" => false,
            "testMode" => $testMode,
        );
    }

    /**
     * Create Payment
     *
     * @return string|array
     * @throws \Exception
     */
    public function createDaviplataPayment($order_id, array $checkout)
    {
        $order = new \WC_Order($order_id);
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
        $myIp=$this->getCustomerIp();
        $confirm_url = $checkout["confirm_url"];
        $response_url = $checkout["response_url"];
        $customerName = $checkout["name"]??$checkout[""]["name"];
        $explodeName = explode(" ", $customerName);
        $name = $explodeName[0];
        $lastName = $explodeName[1];
        //$person_type= $checkout["person_type"]??$checkout[""]["person_type"];
        //$holder_address= $checkout["address"]??$checkout[""]["address"];
        $person_type= 'PN';
        $holder_address=$order->get_billing_address_1();
        $doc_type= $checkout["identificationtype"]??$checkout["identificationType"]??$checkout["documentType"];
        $doc_number= $checkout["doc_number"]??$checkout[""]["doc_number"]??$checkout["document"]??$_POST['docNumberError']??$_POST['identificationTypeError'];
        $email= $checkout["email"]??$checkout[""]["email"];
        $cellphonetype= $checkout["cellphonetype"]??$checkout[""]["cellphonetype"];
        $cellphone = $_POST["cellphone"]??$checkout["cellphone"]??$checkout[""]["cellphone"];
        $cellphonetypeIn = explode("+", $cellphonetype)[1];
        $city = WC()->countries->get_base_city() !='' ? WC()->countries->get_base_city():$order->get_shipping_city();
        $testMode = $this->cuspay->storeConfig->isTestMode()??false;
        return  array(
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
            "ip" => $myIp,
            "urlResponse" => $response_url,
            "urlConfirmation" => $confirm_url,
            "methodConfirmation" => "POST",
            "extra1" => (string)$order->get_id(),
            "vtex" => true,
            "testMode" => $testMode,
        );
    }


    public function cleanCharacters($string)
    {
        $string = str_replace(' ', '-', $string);
        $patern = '/[^A-Za-z0-9\-]/';
        return preg_replace($patern, '', $string);
    }

    public function paramsBilling($subscriptions, $order, $checkout)
    {
        $data = [];
        $subscription = end($subscriptions);
        if ($subscription) {
            $data['token_card'] = $checkout['token'];
            $data['customer_id'] = $checkout['customer_id'];
            $data['name'] = $checkout['name'];
            $data['email'] = $checkout['email'];
            $data['phone'] = $checkout['cellphone'];
            $data['country'] = $checkout['countrytype'];
            $data['city'] = $checkout['country'];
            $data['address'] = $checkout['address'];
            $data['doc_number'] = $checkout['doc_number'];
            $data['type_document'] = $checkout['identificationtype'];
            return $data;
        } else {
            $redirect = array(
                'result' => 'fail',
                'redirect' => add_query_arg('order-pay', $order->id, add_query_arg('key', $order->order_key, get_permalink(woocommerce_get_page_id('pay'))))
            );
            wc_add_notice('EL producto que intenta pagar no es permitido', 'error');
            wp_redirect($redirect["redirect"]);
            die();
        }

    }


    public function string_sanitize($string, $force_lowercase = true, $anal = false) {
        $strip = array("~", "`", "!", "@", "#", "$", "%", "^", "&", "*", "(", ")", "_", "=", "+", "[", "{", "]","}", "\\", "|", ":", "\"", "'", "&#8216;", "&#8217;", "&#8220;", "&#8221;", "&#8211;", "&#8212;","â€”", "â€“", "<", ">", "/", "?");
        $clean = trim(str_replace($strip, "", wp_strip_all_tags($string)));
        $clean = preg_replace('/\s+/', "_", $clean);
        $clean = ($anal) ? preg_replace("/[^a-zA-Z0-9]/", "", $clean) : $clean ;
        return $clean;
    }

    public function getCustomerIp(){
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_X_CLUSTER_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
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

    public function returnParameterToThankyouPage($transactionInfo, $payment, $order_id)
    {
        return array(
            'order_id' => $order_id,
            'transaction_id' => $transactionInfo['id'],
            'payment_method' => $payment,
            'status' => $transactionInfo['status'],
        );
    }
}