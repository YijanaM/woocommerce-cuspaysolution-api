<?php

namespace CusPaySolution\Woocommerce;


use CusPaySolution\Woocommerce\Hooks\Options;
use CusPaySolution\Woocommerce\Hooks\Order;
use CusPaySolution\Woocommerce\Hooks\Plugin;
use CusPaySolution\Woocommerce\Hooks\Admin;
use CusPaySolution\Woocommerce\Hooks\Blocks;
use CusPaySolution\Woocommerce\Hooks\Checkout;
use CusPaySolution\Woocommerce\Hooks\Endpoints;
use CusPaySolution\Woocommerce\Hooks\Scripts;
use CusPaySolution\Woocommerce\Hooks\Gateway;
use CusPaySolution\Woocommerce\Hooks\Template;

if (!defined('ABSPATH')) {
    exit;
}

class Hooks
{
    public Admin $admin;

    public Blocks $blocks;

    public Checkout $checkout;

    public Endpoints $endpoints;

    public Gateway $gateway;

    public Options $options;

    public Order $order;

    public Plugin $plugin;

    public Scripts $scripts;

    public Template $template;

    public function __construct(
        Admin $admin,
        Blocks $blocks,
        Checkout $checkout,
        Endpoints $endpoints,
        Gateway $gateway,
        Options $options,
        Order $order,
        Plugin $plugin,
        Scripts $scripts,
        Template $template
    ){
        $this->admin     = $admin;
        $this->blocks    = $blocks;
        $this->checkout  = $checkout;
        $this->endpoints = $endpoints;
        $this->gateway   = $gateway;
        $this->options   = $options;
        $this->order     = $order;
        $this->plugin    = $plugin;
        $this->scripts   = $scripts;
        $this->template  = $template;
    }


}