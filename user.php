<?php

class User {
    protected $nama;
    protected $alamat;

    public function __construct($nama, $alamat){
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function getNama(){ //mengambil data nama dan alamat
        return $this->nama;
    }

    public function getAlamat(){
        return $this->alamat;
    }
}

class Pembeli extends User {

    public function lacakPaket($paket){
        return $paket->getStatus();
    }
}

class Kurir extends User {

    public function antarPaket($paket){
        $paket->updateStatus("Kurir sedang mengantar paket"); 
    }
}

class Paket { 

    private $nomorResi;
    private $berat;
    private $telp;
    private $status;
    private $riwayat = [];

    public function __construct($nomorResi,$berat,$telp){
    $this->nomorResi = $nomorResi;
    $this->berat = $berat;
    $this->telp = $telp;

    if(strlen($nomorResi) >= 5){
        $this->status = "Paket sedang dilacak";
        $this->riwayat[] = "Paket sedang dilacak";
    }else{
        $this->status = "Nomor Resi Tidak Valid";
        $this->riwayat[] = "Nomor Resi Tidak Valid";
    }
}

    public function updateStatus($statusBaru){
        $this->status = $statusBaru;
        $this->riwayat[] = $statusBaru;
    }

    public function konfirmasiPenerima(){
        $this->updateStatus("Paket telah diterima");
    }

    public function cekResi(){
        return strlen($this->nomorResi) >= 5;
    }

    public function getResi(){ // mengambil data paket
        return $this->nomorResi;
    }

    public function getBerat(){
        return $this->berat;
    }

    public function getTelp(){
        return $this->telp;
    }

    public function getStatus(){
        return $this->status;
    }

    public function getRiwayat(){
        return $this->riwayat;
    }
}

class Gudang {

    private $lokasi;
    private $kapasitas;

    public function __construct($lokasi,$kapasitas){
        $this->lokasi = $lokasi;
        $this->kapasitas = $kapasitas;
    }

    public function getLokasi(){
        return $this->lokasi;
    }

    public function getKapasitas(){
        return $this->kapasitas;
    }
}
//class, objek, inheritace, encapsulation, construct
?>