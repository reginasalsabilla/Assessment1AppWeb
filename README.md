Sistem Pengelolaan Hewan (OOP PHP)
Deskripsi Program
Program ini merupakan contoh penerapan Object-Oriented Programming (OOP) dalam bahasa PHP dengan tema Sistem Pengelolaan Hewan di Kebun Binatang.
Kode ini menampilkan konsep dasar OOP seperti Encapsulation, Inheritance, dan Polymorphism melalui tiga kelas utama: Hewan, Mamalia, dan Burung.

Struktur Kelas
1. Hewan (Class Induk)
Kelas ini menjadi dasar bagi semua jenis hewan.

Properti:
$id → ID unik untuk setiap hewan
$nama → Nama hewan
Fitur:
Menggunakan encapsulation dengan protected agar hanya dapat diakses lewat getter dan setter.
Memiliki method umum displayInfo() untuk menampilkan informasi hewan.

2. Mamalia (Class Turunan)
Menurunkan sifat dari Hewan dan menambahkan properti baru.
Properti tambahan:
$jenisBulu → Menjelaskan jenis bulu mamalia
Fitur:
Menggunakan inheritance dengan parent::__construct().
Override method displayInfo() untuk menampilkan informasi khusus mamalia.

3. Burung (Class Turunan)
Turunan lain dari Hewan dengan karakteristik berbeda.
Properti tambahan:
$warnaBulu → Menjelaskan warna bulu burung
Fitur:
Menggunakan inheritance dan polymorphism untuk mengganti perilaku method displayInfo() sesuai jenis burung.

Konsep OOP yang Diterapkan
Konsep	Penjelasan	Contoh dalam Kode
Encapsulation	Penggunaan protected agar data tidak bisa diakses langsung dari luar class	protected $id; protected $nama;
Inheritance	Pewarisan sifat dari class induk Hewan ke Mamalia dan Burung	class Mamalia extends Hewan
Polymorphism	Method displayInfo() memiliki perilaku berbeda di setiap class turunan	Override method pada Mamalia & Burung
Constructor	Menginisialisasi data saat objek dibuat	__construct($id, $nama)

Ketika dijalankan di browser, hasilnya:
Mamalia bernama Singa memiliki bulu jenis Cokelat.
Burung bernama Merpati memiliki warna bulu Putih.
Mamalia bernama Gajah memiliki bulu jenis Abu-abu.

Cara Menjalankan :
Simpan kode di file bernama hewan.php.
Letakkan file tersebut di dalam folder server lokal (misalnya htdocs pada XAMPP).
Jalankan server lokal.

Buka browser dan akses:
http://localhost/hewan.php

Kesimpulan
Program ini menunjukkan bagaimana konsep OOP PHP dapat digunakan untuk membangun sistem sederhana namun terstruktur, yang mudah dikembangkan untuk skala lebih besar seperti manajemen kebun binatang atau database hewan digital.
