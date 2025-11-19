<?php

namespace CusPaySolution\Woocommerce\Transactions;

use CusPaySolution\Woocommerce\Gateways\AbstractGateway;
use CusPaySolution\Woocommerce\WoocommerceCusPaySolution;

abstract class AbstractTransaction
{

    protected WoocommerceCusPaySolution $cuspay;

    protected AbstractGateway $gateway;

    /**
     * Abstract Transaction constructor
     *
     * @param AbstractGateway $gateway
     * @param \WC_Order|null $order
     * @param array|null $checkout
     */
    public function __construct(AbstractGateway $gateway, ?\WC_Order $order, array $checkout = null)
    {
        global $cuspay;

        $this->cuspay = $cuspay;
        $this->gateway     = $gateway;
    }

}