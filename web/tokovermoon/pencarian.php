<?php include 'koneksi.php'; ?>
<?php
$keyword = $_GET["keyword"];

$semuadata = array();
$ambil = $koneksi->query("SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%' OR deskripsi_produk LIKE '%$keyword%'");
while($pecah = $ambil->fetch_assoc())
{
    $semuadata[]=$pecah;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pencarian</title>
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
        <h3>Hasil Pencarian : <?php echo $keyword ?></h3>
        <?php if (empty($semuadata)): ?>
            <div class="alert alert-danger">Produk <strong><?php echo $keyword ?></strong> Tidak Ditemukan</div>
        <?php endif ?>
        <div class="row">

            <?php foreach($semuadata as $key => $value): ?>

            <div class="col-md-3">
                <div class="thumbnail">
                    <img src="foto_produk/<?php echo $value["foto_produk"] ?>" alt="" class="img-responsive">
                    <div class="caption">
                        <h3><?php echo $value["nama_produk"] ?></h3>
                        <h5>Rp. <?php echo number_format($value['harga_produk']) ?></h5>
                        <a href="beli.php?id=<?php echo $value["id_produk"]; ?>" class="btn btn-primary">Beli</a>
                        <a href="detail.php?id=<?php echo $value["id_produk"]; ?>" class="btn btn-default">Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach ?>
        </div>
    </div>

<br style="display: block; content: 'content'; margin-top: 15%;">
<?php include 'footer.php'; ?>

</body>
</html>