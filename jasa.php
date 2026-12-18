<?php

namespace Pbo\Marketplace;

require_once('./property_constant.php');
require_once('./Payment.php');

use Pbo\Marketplace\produk;
use pbo\Marketplace\Payment;

class jasa {

    use produk;
    public function payment(payment $payment){

         return $payment->pay();

    }

}