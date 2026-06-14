<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
// Proses dijalankan jika form sudah diisi (Materi Pemrosesan Form)
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    // Mengamankan kata kunci pencarian untuk URL
    $keyword = urlencode($_GET['negara']);
    
    // URL API REST Countries v3.1 yang aktif saat ini
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    // ==========================================
    // SEKSI CURL (MURNI SESUAI MODUL HALAMAN 10)
    // ==========================================
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
    
    // SOLUSI UTAMA: Mengabaikan proteksi SSL Localhost XAMPP agar data tidak diblokir
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);
    // ==========================================

    // Mengubah JSON dari API menjadi Object PHP (Sesuai Modul)
    $data = json_decode($response);

    // Validasi apakah data berhasil masuk dan berbentuk array
    if (is_array($data) && isset($data[0])) {
        
        // Menampilkan data sesuai kode praktikum yang kamu inginkan
        echo "<br>Proses API Sukses.<br>";
        echo "Nama Negara: " . $data[0]->name->common . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . " Jiwa";
        
    } else {
        // Jika cURL gagal koneksi atau nama negara salah ketik
        echo "<br>Negara tidak ditemukan! (Pastikan gunakan bahasa Inggris, contoh: japan, germany)";
    }
}
?>