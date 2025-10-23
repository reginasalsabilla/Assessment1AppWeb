<?php
// Class Induk: Hewan
class Hewan {
    // Encapsulation: properti dibuat protected agar hanya bisa diakses lewat getter/setter
    protected $id;
    protected $nama;

    // Constructor untuk inisialisasi objek
    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    // Getter dan Setter
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Method umum
    public function displayInfo() {
        return "Hewan dengan ID {$this->id} bernama {$this->nama}.";
    }
}

// Class Turunan: Mamalia
class Mamalia extends Hewan {
    private $jenisBulu;

    public function __construct($id, $nama, $jenisBulu) {
        parent::__construct($id, $nama); // memanggil constructor induk
        $this->jenisBulu = $jenisBulu;
    }

    // Override method displayInfo (Polymorphism)
    public function displayInfo() {
        return "Mamalia bernama {$this->nama} memiliki bulu jenis {$this->jenisBulu}.";
    }
}

// Class Turunan: Burung
class Burung extends Hewan {
    private $warnaBulu;

    public function __construct($id, $nama, $warnaBulu) {
        parent::__construct($id, $nama);
        $this->warnaBulu = $warnaBulu;
    }

    // Override method displayInfo (Polymorphism)
    public function displayInfo() {
        return "Burung bernama {$this->nama} memiliki warna bulu {$this->warnaBulu}.";
    }
}

// Membuat beberapa objek
$hewan1 = new Mamalia(1, "Singa", "Cokelat");
$hewan2 = new Burung(2, "Merpati", "Putih");
$hewan3 = new Mamalia(3, "Gajah", "Abu-abu");

// Menampilkan hasil di browser
echo $hewan1->displayInfo() . "<br>";
echo $hewan2->displayInfo() . "<br>";
echo $hewan3->displayInfo() . "<br>";
?>
