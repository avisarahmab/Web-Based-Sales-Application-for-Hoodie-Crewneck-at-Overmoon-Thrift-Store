<?php
session_start();
//mendapatkan id_produk dari url
$id_produk = $_GET['id'];

//jika sudah ada produk tersebut di keranjang, maka produk itu jumlahnya di +1
if(isset($_SESSION['keranjang'][$id_produk]))
{
    $_SESSION['keranjang'][$id_produk] > 1;
}

//selain itu (belum ada di keranjang), maka produk tersebut dianggap dibeli 1
else
{
    $_SESSION['keranjang'][$id_produk] = 1;
}



//echo "<pre>";
//print_r($_SESSION);
//echo "</pre>";

echo "<script>alert('Produk Telah Dimasukkan Ke Keranjang Belanja');</script>";
echo "<script>location='keranjang.php';</script>";
?>;