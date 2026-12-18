<?php

//panggil file propertyconstant
require('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./qris.php');
use pbo\Marketplace\VirtualAccount;
use pbo\Marketplace\qris;


use pbo\Marketplace\jasa;
//object
$produk = new jasa ();

$produk -> setKode("PR001")
        -> setNama("laptop")
        -> setHarga(10000000)
        -> setStok(5);

//hasil
echo "produk: ". $produk->getnama();
echo "<br/>";

echo "harga: ". $produk->getharga();
echo "<br/>";

echo "stok: ". $produk->getstok();
echo "<br/>";


echo "pajak: ". $produk->pajak()."%";
echo "<br/>";
echo "<br/>";
echo "total harga setelah pajak: Rp.". $produk->total();
echo "<br/>";
echo "metode pembayaran: ". $produk->payment(new VirtualAccount());

echo "<br/>";
echo "metode pembayaran: ". $produk->payment(new qris());