<?php
session_start();
include 'koneksi.php';

$id_pembelian = $_GET["id"];

$ambil = $koneksi->query("SELECT * FROM pembayaran LEFT JOIN pembelian
    ON pembayaran.id_pembelian=pembelian.id_pembelian WHERE pembelian.id_pembelian = '$id_pembelian'");
$detbay = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detbay);
// echo "</pre>";

//jika belum ada data pembayaran
if (empty($detbay))
{
    echo "<script>alert('Belum Ada Data Pembayaran')</script>";
    echo "<script>location='riwayat.php'</script>";
    exit();
}

//jika data pelanggan yg bayar tidak sesuai dengan yg login
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

if ($_SESSION["pelanggan"]['id_pelanggan'] != $detbay["id_pelanggan"])
{
    echo "<script>alert('Anda Tidak Berhak Melihat Pembayaran Orang lain')</script>";
    echo "<script>location='riwayat.php'</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lihat Pembayaran</title>
    <link rel="stylesheet" href="admin/assets1/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="admin/assets1/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="admin/assets1/dist/css/main.css">
</head>
<body>

    <?php include 'menu.php'; ?>
    
    <div class="container">
        <h3>Lihat Pembayaran</h3>
        <div class="row">
            <div class="col-md-6">
            <table class="table">
                <tr>
                    <th>Nama</th>
                    <td><?php echo $detbay["nama"] ?></td>
                </tr>
                <tr>
                    <th>Bank</th>
                    <td><?php echo $detbay["bank"] ?></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td><?php echo $detbay["tanggal"] ?></td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>Rp. <?php echo number_format($detbay["jumlah"]) ?></td>
                </tr>
            </table>
            </div>
            <div class="col-md-6">
                <img src="bukti_pembayaran/<?php echo $detbay["bukti"] ?>" alt="" class="img-responsive">
            </div>
        </div>
    </div>

<br style="display: block; content: 'content'; margin-top: 15%;">
<?php include 'footer.php'; ?>

</body>
</html>