<?php

namespace CusPaySolution\Woocommerce;
use CusPaySolution\Woocommerce\Helpers\PaymentMethods;
use CusPaySolution\Woocommerce\Helpers\Session;
use CusPaySolution\Woocommerce\Helpers\Url;

if (!defined('ABSPATH')) {
    exit;
}

class Helpers
{
    public PaymentMethods $paymentMethods;

    public Session $session;

    public Url $url;

    public function __construct(
        PaymentMethods $paymentMethods,
        Session $session,
        Url $url
    ){
        $this->paymentMethods = $paymentMethods;
        $this->session        = $session;
        $this->url      = $url;
    }
}