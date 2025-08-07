<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Pelanggan</title>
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
        <div class="row text-center ">
            <div class="col-md-12">
                <br /><br />
                <h2>Welcome To Overmoon</h2>
               
                <h3><i class="fa fa-home"></i>Silahkan Login</h3>
                 <br />
            </div>
        </div>
    <div class="row">
        <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <strong>Login Pelanggan</strong>
                </div>
                <div class="panel-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <button class="btn btn-primary" name="login">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    
<?php
//jika ada tombol login(tombol login ditekan)
if (isset($_POST["login"]))
{
    
    $email = $_POST["email"];
    $password = $_POST["password"];
    //lakukan query cek akun di tabel pelanggan di db
    $ambil = $koneksi->query("SELECT * FROM pelanggan
        WHERE email_pelanggan='$email' AND password_pelanggan='$password'");

    //menghitung akun yang terambil
    $akunyangcocok = $ambil->num_rows;

    //jika 1 akun yang cocok, maka diloginkan
    if ($akunyangcocok==1)
    {
        //anda sudah login
        //mendapatkan akun dalam bentuk array
        $akun = $ambil->fetch_assoc();
        //simpan di session pelanggan
        $_SESSION["pelanggan"] = $akun;
        echo "<script>alert('Anda Sukses Login');</script>";

        //jika sudah belanja
        if (isset($_SESSION["keranjang"]) OR !empty($_SESSION["keranjang"]))
        {
            echo "<script>location='checkout.php';</script>";
        }
        else
        {
            echo "<script>location='riwayat.php';</script>";
        }
        
    }
    else
    {
        //anda gagal login
        echo "<script>alert('Anda Gagal Login, Periksa Akun Anda');</script>";
        echo "<script>location='login.php';</script>";
    }
}
?>
<br style="display: block; content: 'content'; margin-top: 15%;">
<?php include 'footer.php'; ?>

</body>
</html>