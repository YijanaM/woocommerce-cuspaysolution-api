<?php

namespace CusPaySolution\Woocommerce\Blocks;

use CusPaySolution\Woocommerce\Helpers\Template;

if (!defined('ABSPATH')) {
    exit;
}

class DaviplataBlock extends AbstractBlock
{
    protected $scriptName = 'daviplata';

    protected $name = 'woo-cuspay-daviplata';

    /**
     * CustomBlock constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->storeTranslations = $this->cuspay->storeTranslations->daviplataCheckout;
    }

    /**
     * Set payment block script params
     *
     * @return array
     */
    public function getScriptParams(): array
    {
        return [
            'content' => Template::html(
                'public/checkout/daviplata-checkout',
                $this->gateway->getPaymentFieldsParams()
            ),
        ];
    }
}
