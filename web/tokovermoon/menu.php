            <!-- navbar -->
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top" id="mainNav" style="color: #ffffff">
    <div class="navbar-collapse">
        <div class="container">
            <div class="navbar-header">
                <button class="navbar-toggle collapsed" data-toggle="collapse" data-target="#naff" >
                    <i class="fa fa-bars fa-2x" style="color: #6c7d8f"></i>
                </button>
                <a href="index.php" class="navbar-brand" style="color:##2a333c">Overmoon</a>
            </div>
            <div class="collapse navbar-collapse" id="naff">
                <ul class="nav navbar-nav">
                    <li><a href="index.php" style="color:##2a333c">Home</a></li>
                    <li><a href="keranjang.php" style="color:##2a333c">Keranjang</a></li>
                    <!-- <!-jika sudah login(ada session pelanggan) -->
                    <?php if (isset($_SESSION["pelanggan"])): ?>
                        <li><a href="riwayat.php" style="color:##2a333c">Riwayat Belanja</a></li>
                        <li><a href="logout.php" style="color:##2a333c">Logout</a></li>
                    <!-- selain itu (belum login||belum ada session pelanggan) -->
                    <?php else: ?>
                        <li><a href="login.php" style="color:##2a333c">Login</a></li>
                        <li><a href="daftar.php" style="color:##2a333c">Daftar</a></li>
                    <?php endif ?>

                    <li><a href="checkout.php" style="color:##2a333c">Checkout</a></li>
                </ul>

                <form action="pencarian.php" method="get" class="navbar-form navbar-right">
                    <input type="text" class="form-control" name="keyword">
                    <button class="btn btn-primary">Cari</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style type="text/css">
    .navbar-expand-lg {
    background-color: #fde4bc;
    font-size:16px;
    }
</style>