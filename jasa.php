<?php

namespace pbo\Marketplace;

require_once('./PropertyConstan.php');
require_once('./Payment.php');

use pbo\Marketplace\Produk;
use pbo\Marketplace\Payment;

class jasa {

    use Produk;

    public function payment(Payment $payment) {
        
        return $payment->pay();

    }
}

?>