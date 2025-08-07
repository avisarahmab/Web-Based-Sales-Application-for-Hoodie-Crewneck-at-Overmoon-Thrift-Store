<?php
session_start();
//koneksi ke database
include 'koneksi.php';

//jika tidak ada session pelanggan (belon login)
if(empty($_SESSION["pelanggan"]) || !isset($_SESSION["pelanggan"]))
{
    echo "<script>alert('Silahkan Login'); </script>";
    echo "<script>location='login.php';</script>";
    exit();
}

//mendapatkan id_pembelian dari url
$idpem = $_GET["id"];
$ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pembelian='$idpem'");
$detpem = $ambil->fetch_assoc();

//mendapatkan id_pelanggan yg beli
$id_pelanggan_beli = $detpem["id_pelanggan"];
//mendapatkan id_pelanggan yg login
$id_pelanggan_login = $_SESSION["pelanggan"]["id_pelanggan"];

if ($id_pelanggan_login !== $id_pelanggan_beli)
{
    echo "<script>alert('Jangan Lihat Punya Orang Lain!'); </script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
     <title>Pembayaran</title>
     <link rel="stylesheet" href="admin/assets1/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="admin/assets1/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="admin/assets1/dist/css/main.css">
    <link rel="stylesheet" href="admin/assets/css/font-awesome.css"/>
</head>
<body>
    
    <?php include 'menu.php'; ?>

    <div class="container">
        <h2>Konfirmasi Pembayaran</h2>
        <p>Kirim Bukti Pembayaran Anda Di Sini</p>
        <div class="alert alert-info">Total Tagihan Anda <strong><?php echo number_format($detpem["total_pembelian"]) ?></strong></div>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Penyetor</label>
                <input type="text" class="form-control" name="nama">
            </div>
            <div class="form-group">
                <label>Bank</label>
                <input type="text" class="form-control" name="bank">
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="text" class="form-control" name="jumlah" min="1">
            </div>
            <div class="form-group">
                <label>Foto Bukti</label>
                <input type="file" class="form-control" name="bukti">
                <p class="text-danger">Foto Bukti Harus JPG Maks. 2MB</p>
            </div>
            <button class="btn btn-primary" name="kirim">Kirim</button>
        </form>
    </div>

<?php
//jika ada tombol kirim
if (isset($_POST["kirim"]))
{
    //upload dulu foto bukti
    $namabukti = $_FILES["bukti"]["name"];
    $lokasibukti = $_FILES["bukti"]["tmp_name"];
    $namafiks = date("YmdHis").$namabukti;
    move_uploaded_file($lokasibukti, "bukti_pembayaran/$namafiks");

    $nama = $_POST["nama"];
    $bank = $_POST["bank"];
    $jumlah = $_POST["jumlah"];
    $tanggal = date("Y-m-d");

    //simpan pembayaran
    $koneksi->query("INSERT INTO pembayaran(id_pembelian, nama, bank, jumlah, tanggal, bukti)
        VALUES ('$idpem','$nama','$bank','$jumlah','$tanggal','$namafiks') ");

    //update data pembeliannya dari pending menjadi sudah kirim pembayaran
    $koneksi->query("UPDATE pembelian SET status_pembelian='Sudah Mengirim Pembayaran'
        WHERE id_pembelian='$idpem'");

    echo "<script>alert('Terimakasih Sudah Mengirimkan Bukti Pembayaran'); </script>";
    echo "<script>location='riwayat.php';</script>";
}
?>

<br style="display: block; content: 'content'; margin-top: 15%;">
<?php include 'footer.php'; ?>

</body>
</html>