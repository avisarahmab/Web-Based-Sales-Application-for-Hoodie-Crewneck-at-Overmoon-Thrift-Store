<?php
$semudata=array();
$tgl_mulai="";
$tgl_selesai="";
$status = "";
if (isset($_POST["kirim"]))
{
    $tgl_mulai = $_POST["tglm"];
    $tgl_selesai = $_POST['tgls'];
    $status = $_POST["status"];
    $ambil = $koneksi->query("SELECT * FROM pembelian pm LEFT JOIN pelanggan pl ON pm.id_pelanggan=pl.id_pelanggan
        WHERE status_pembelian='$status' AND tanggal_pembelian BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
        while($pecah = $ambil->fetch_assoc())
        {
            $semudata[]=$pecah;
        }
        // echo "<pre>";
        // print_r($semudata);
        // echo "</pre>";
}
?>

<h2>Laporan Pembelian dari <?php echo $tgl_mulai?> hingga <?php echo $tgl_selesai?></h2>
<hr>

<form method="post">
    <div class="row"></div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" class="form-control" name="tglm" value="<?php echo $tgl_mulai ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" class="form-control" name="tgls" value="<?php echo $tgl_selesai ?>">
        </div>
    </div>
    <div class="col-md-3">    
        <label>Status</label>
        <select class="form-control" name="status">
            <option value="">Pilih Status</option>
            <option value="Belum Dibayar"   <?php echo $status=="Belum Dibayar"?"selected":""; ?>>Belum Dibayar</option>
            <option value="Sudah Mengirim Pembayaran"   <?php echo $status=="Sudah Mengirim Pembayaran"?"selected":""; ?>>Sudah Mengirim Pembayaran</option>
            <option value="Dibatalkan"   <?php echo $status=="Dibatalkan"?"selected":""; ?>>Dibatalkan</option>
            <option value="Barang Dikirim"   <?php echo $status=="Barang Dikirim"?"selected":""; ?>>Barang Dikirim</option>
            <option value="Selesai"   <?php echo $status=="Selesai"?"selected":""; ?>>Selesai</option>
        </select>
    </div>
    <div class="col-md-2">
        <label>&nbsp;</label><br>
        <button class="btn btn-primary" name="kirim">Lihat</button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $total=0; ?>
        <?php foreach($semudata as $key => $value): ?>
        <?php $total+=$value['total_pembelian'] ?>  
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $value["nama_pelanggan"] ?></td>
            <td><?php echo date("d F Y",strtotime($value["tanggal_pembelian"])) ?></td>
            <td>Rp. <?php echo number_format($value["total_pembelian"]) ?></td>
            <td><?php echo $value["status_pembelian"] ?></td>
        </tr>
        <?php endforeach?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Total</th>
            <th>Rp. <?php echo number_format($total) ?></th>
            <th></th>
        </tr>
    </tfoot>
</table>

<a href="download_laporan.php?tglm=<?php echo $tgl_mulai ?>&tgls=<?php echo $tgl_selesai ?>&status=<?php echo $status ?>">Download PDF</a>