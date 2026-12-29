
<?php
// 1. Deklarasi Variabel
$namaProduk = "Seblak Komplit";
$hargaSatuan = 15000;
$jumlahBeli = 3;
$diskonPersen = 0.1;
$tersedia = true;
$varianRasa = ["Original", "Pedas", "Extra Pedas"];

// 2. Perhitungan Transaksi
$subtotal = $hargaSatuan * $jumlahBeli;
$potongan = $subtotal * $diskonPersen;
$totalBayar = $subtotal - $potongan;

// 3. Menampilkan Ringkasan Transaksi
echo "<h2>RINGKASAN TRANSAKSI</h2>";

echo "Nama Produk : " . $namaProduk . "<br>";
echo "Harga Satuan : Rp " . number_format($hargaSatuan, 0, ',', '.') . "<br>";
echo "Jumlah Beli : " . $jumlahBeli . "<br>";
echo "Diskon : " . ($diskonPersen * 100) . "%<br>";

echo "Ketersediaan : " . ($tersedia ? "Tersedia" : "Tidak Tersedia") . "<br>";

echo "Varian Rasa : " . implode(", ", $varianRasa) . "<br>";

echo "<hr>";

echo "Subtotal : Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
echo "Potongan : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
echo "<b>Total Bayar : Rp " . number_format($totalBayar, 0, ',', '.') . "</b><br>";

echo "<hr>";

// 4. Bukti Inspeksi Tipe Data
echo "<h2>BUKTI INSPEKSI TIPE DATA</h2>";

echo "<pre>";

var_dump($namaProduk);
var_dump($hargaSatuan);
var_dump($jumlahBeli);
var_dump($diskonPersen);
var_dump($tersedia);
var_dump($varianRasa);

echo "</pre>";
?>
