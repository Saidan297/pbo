<?php
namespace pbo\Marketplace;

require_once('./Payment.php');

use pbo\Marketplace\Payment;

class qris extends Payment {

    public function pay() {
        return "bayar via qris";
    }
}