<?php
require_once "user.php";

$data = false;

if(isset($_POST['cek'])){ 

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat']; //data berasal dari inputan pengguna
    $resi = $_POST['resi'];
    $berat = $_POST['berat'];
    $telp = $_POST['telpon'];

    $pembeli = new Pembeli($nama,$alamat);
    $kurir = new Kurir("Budi Kurir","Jakarta");
    $gudang = new Gudang("Gudang Jakarta Timur",500);

    $paket = new Paket($resi,$berat,$telp);

    if($paket->cekResi()){
        $paket->updateStatus("Dalam pengiriman");
        $kurir->antarPaket($paket);
        $paket->konfirmasiPenerima();
    }

    $data = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>QuickShip</title>
    <style>
       body{
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    text-align: center;
    }

    form{
    background: white;
    width: 400px;
    margin: 20px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    input{
    width: 60%;
    padding: 8px;
    margin: 5px 0;
    }

    button{
    margin-top: 10px;
    padding: 10px 20px;
    background: #131313;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    }

    button:hover{
    background: #444;
    }

    .riwayat-box{
    width: 500px;
    margin: 20px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: left;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .status-box{
    background: #eeeeee;
    padding: 15px;
    margin-top: 15px;
    border-radius: 10px;
    }

    .status{
    margin-top: 12px;
    }

    .bulat{
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: black;
    display: inline-block;
    margin-right: 10px;
    vertical-align: middle;
    }

    h2,h3{
    text-align: center;
    }
    </style>
</head>
<body>
<h2>Sistem Pengiriman Paket</h2>
<form method="post">

    Nama Pembeli <input type="text" name="nama" required><br>
    Alamat <input type="text" name="alamat" required><br>
    Nomor Resi <input type="text" name="resi" required><br>
    Berat Paket (Kg) <input type="number" name="berat" required><br>
    No Telp <input type="number" name="telpon" required><br>
<button type="submit" name="cek"> Cek Pengiriman</button>

</form>
<?php if($data){ ?>

<div class="riwayat-box">
<h3>Riwayat Pengiriman Paket</h3>

Nama Pembeli : <?= $pembeli->getNama(); ?> <br>
Alamat : <?= $pembeli->getAlamat(); ?><br>
Nomor Resi : <?= $paket->getResi(); ?><br>
Validasi Resi : <?= $paket->cekResi() ? "Valid" : "Tidak Valid"; ?><br>
Berat Paket : <?= $paket->getBerat(); ?> Kg<br>
No Telp : <?= $paket->getTelp(); ?><br>
Kurir : <?= $kurir->getNama(); ?><br>
Gudang : <?= $gudang->getLokasi(); ?><br>
<div class="status-box">
<h3>Status Paket</h3>

<?php foreach($paket->getRiwayat() as $r){ ?>
<div class="status">
    <span class="bulat"></span>
    <?= $r ?>
</div>
<?php } ?>
</div>
</div>
<?php } ?>

</body>
</html>
