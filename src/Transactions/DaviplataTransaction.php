<?php

namespace CusPaySolution\Woocommerce\Transactions;

use CusPaySolution\Woocommerce\Gateways\AbstractGateway;

class DaviplataTransaction extends AbstractPaymentTransaction
{

    /**
     * Daviplata Transaction constructor
     *
     * @param AbstractGateway $gateway
     * @param \WC_Order $order
     * @param array $checkout
     */
    public function __construct(AbstractGateway $gateway, \WC_Order $order, array $checkout)
    {
        parent::__construct($gateway, $order, $checkout);
    }

}