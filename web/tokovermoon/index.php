<?php
session_start();
//koneksi ke database
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Thrift Overmoon</title>
    <!-- <link rel="stylesheet" href="admin/assets/css/bootstrap.css"> -->
    <link rel="stylesheet" href="admin/assets1/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="admin/assets1/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="admin/assets1/OwlCarousel/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="admin/assets1/dist/css/main.css">
    <link rel="stylesheet" href="admin/assets/css/font-awesome.css"/>
</head>
<body style="background-color:#2a333c">

<?php include 'menu.php'; ?>
<header class="masthead  bg-primary text-white text-center"style="background-color:#2a333c">
            <div class="container d-flex align-items-center flex-column">
                <!-- Masthead Avatar Image-->
                <br>
                <img class="masthead-avatar mb-5" src="admin/assets/img/overmoon1.png" alt="..."  /><br>
            </div>
                <!-- Masthead Heading-->
               
             <!-- <h1 class="masthead-heading text-uppercase mb-0" style="color: #fee4bc">WELCOME TO OVERMOON</h1> -->
                <!-- Icon Divider-->
                <!-- <div class="divider-custom divider-light" style="color: #fee4bc">
                    <div class="divider-custom-icon">
                        <i class="fa fa-moon fa-2x"></i>
                        <i class="fa fa-moon fa-2x"></i>
                        <i class="fa fa-moon fa-2x"></i>
                    </div>
                </div> -->
                <!-- Masthead Subheading-->
                <!-- <br>
                <p class="masthead-subheading font-weight-light mb-0" style="color: #fee4bc"> THRIFT SHOP </p> -->
        </header>
<!-- konten -->

<!-- Portfolio Grid-->
<section class="page-section bg-light"  style="background-color: #ffffff">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase" style="color: ##2a333c">Produk</h2>
            <br><br>
        </div>
        <div class="row">
            <div class="container" >
            <?php $ambil = $koneksi->query("SELECT * FROM produk"); ?>
            <?php while($perproduk = $ambil->fetch_assoc()){ ?>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="thumbnail" style="background-color:#fde4bc;">
                        <img src="foto_produk/<?php echo $perproduk['foto_produk']; ?>" alt="" class="img-responsive">
                        <div class="caption">
                            <h3><?php echo $perproduk['nama_produk']; ?></h3>
                            <h5>Rp. <?php echo number_format($perproduk['harga_produk']); ?></h5>
                            <form method = "get" action="beli.php">
                            <input type="hidden" name="id" value="<?php echo $perproduk['id_produk']; ?>" />
                            <button class="btn btn-primary" <?php if ($perproduk['stok_produk'] < 1){ ?> disabled <?php   } ?>>Beli Produk</button>
        
                            <a href="detail.php?id=<?php echo $perproduk["id_produk"]; ?>" class="btn btn-default">Detail</a>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php' ;?>
</body>
</html>
