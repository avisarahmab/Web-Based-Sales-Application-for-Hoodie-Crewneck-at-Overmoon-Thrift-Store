<h2>Selamat Datang Administrator</h2><br><br>
<!-- <pre><//?php print_r($_SESSION); ?></pre> -->

<!DOCTYPE html>
<html>
<head>
    <title>Admin Home</title>
</head>
<style>
    .summary-produk{
        background-color: #087b63;
        border-radius: 15px;
    }
</style>
<body>
    <!-- konten -->
<section class="konten">
    <div class="container">
        <div class="row">
            <div class="col-md-3"  style="width: 300px;">
                <div class="colspan-3">
                <div class="text-center">
                    <div class="thumbnail">
                        <i class="fa fa-cube fa-5x"></i>
                        <p>Produk</p>
                        <p><a href="index.php?halaman=produk" class="btn btn-primary">Lihat Detail</a></p>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-md-3" style="padding-left:50px; width:350px;">
                    <div class="text-center">
                        <div class="thumbnail">
                            <i class="fa fa-shopping-cart fa-5x"></i>
                            <p>Pembelian</p>
                            <p><a href="index.php?halaman=pembelian" class="btn btn-primary">Lihat Detail</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" style="padding-left:50px; width:350px;">
                    <div class="text-center">
                        <div class="thumbnail" >
                            <i class="fa fa-file fa-5x"></i>
                            <p>Laporan Pembelian</p>
                            <p><a href="index.php?halaman=laporan_pembelian" class="btn btn-primary">Lihat Detail</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>