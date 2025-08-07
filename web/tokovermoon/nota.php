<?php 
session_start();
include 'koneksi.php';?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota Pembelian</title>
    <link rel="stylesheet" href="admin/assets1/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="admin/assets1/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="admin/assets1/dist/css/main.css">
    <link rel="stylesheet" href="admin/assets/css/font-awesome.css"/>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="konten">
    <div class="container">

        
        <!-- nota disini copas dari nota yang di admin -->
        
        <h2>Detail Pembelian</h2>
<?php

$ambil = $koneksi->query("SELECT* FROM pembelian JOIN pelanggan
    ON pembelian.id_pelanggan = pelanggan.id_pelanggan
    WHERE pembelian.id_pembelian = '$_GET[id]'");
$detail = $ambil-> fetch_assoc();
?>

<!--jika pelanggan yang beli tidak sama dengan pelanggan yg login, maka dilarikan ke riwayat.php
karena dia tidak berhak melihat nota orang lain-->
<!-- pelanggan yg beli harus pelanggan yg login-->
<?php
//mendapatkan id_pelanggan yang beli
$idpelangganyangbeli = $detail["id_pelanggan"];

//mendapatkan id_pelanggaan yg login
$idpelangganyanglogin = $_SESSION["pelanggan"]["id_pelanggan"];

if ($idpelangganyangbeli!==$idpelangganyanglogin)
{
    echo "<script>alert('Jangan Nakal');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

?>

<div class="row">
    <div class="col-md-4">
        <h3>Pembelian</h3>
        <strong>No. Pembelian: <?php echo $detail['id_pembelian'] ?></strong><br>
        Tanggal: <?php echo $detail['tanggal_pembelian']; ?><br>
        Total: Rp. <?php echo number_format($detail['total_pembelian']) ?>
    </div>
    <div class="col-md-4">
        <h3>Pelanggan</h3>
        <strong><?php echo $detail['nama_pelanggan']; ?></strong><br>
        <p>
            Tanggal: <?php echo $detail['tanggal_pembelian']; ?> <br>
            Total: <?php echo $detail['total_pembelian']; ?> <br>
        </p>
    </div>
    <div class="col-md-4">
        <h3>Pengiriman</h3>
        <strong><?php echo $detail['nama_kota'] ?></strong><br>
        Ongkos Kirim: Rp. <?php echo number_format($detail['tarif']); ?><br>
        Alamat: <?php echo $detail['alamat_pengiriman']?>
    </div>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Berat</th>
            <th>Jumlah</th>
            <th>Subberat</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php $nomor=1; ?>
        <?php $ambil=$koneksi->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'"); ?>
        <?php while($pecah=$ambil->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
            <td><?php echo $pecah['berat']; ?>Gr.</td>
            <td><?php echo $pecah['jumlah']; ?></td>
            <td><?php echo $pecah['subberat']; ?>Gr.</td>
            <td>Rp. <?php echo number_format($pecah['subharga']);?></td>
        </tr>
        <?php $nomor++; ?>
        <?php } ?>
    </tbody>
</table>
<div class="row">
    <div class="col-md-7">
        <div class="alert alert-info">
            <p>
                Silahkan melakukan pembayaran Rp. <?php echo number_format($detail['total_pembelian']); ?>
                ke <br>
                <strong>BANK BCA 568-13357-23 AN. Avisa Rahma Benedicta</strong>
            </p>
        </div>
        
    </div>
</div>

</div>
    
</section>

<br style="display: block; content: 'content'; margin-top: 15%;">
<?php include 'footer.php'; ?>

</body>
</html>