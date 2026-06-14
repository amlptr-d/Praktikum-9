<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara (Inggris)..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
// Memastikan form sudah diisi sebelum API dijalankan
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    
    // Menggunakan endpoint v3.1 yang merupakan standar aktif saat ini
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    // ==========================================
    // SEKSI CURL (MURNI SESUAI MODUL HALAMAN 10)
    // ==========================================
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    
    // KUNCI SAKTI 1: Memaksa cURL mengikuti pengalihan URL dari server API (Mencegah Zonk)
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    
    // KUNCI SAKTI 2: Bypass SSL Localhost XAMPP agar internet tidak diblokir
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);
    // ==========================================

    // Mengubah JSON menjadi Object PHP (Sesuai Praktikum 6)
    $data = json_decode($response);

    // Validasi apakah data berhasil ditarik dan berupa array
    if (is_array($data) && isset($data[0])) {
        
        // Mempermudah pemanggilan dengan variabel pendek
        $neg = $data[0];
        
        echo "<br><b>Proses API Berhasil.</b><br>";
        echo "Nama Negara: " . $neg->name->common . "<br>";
        echo "Nama Resmi: " . $neg->name->official . "<br>";
        echo "Region/Benua: " . $neg->region . "<br>";
        echo "Populasi : " . number_format($neg->population) . " Jiwa<br>";
        echo "Bendera: <br><img src='" . $neg->flags->png . "' width='150' style='border: 1px solid #ccc; margin-top: 5px;'>";
        
    } else {
        // Jika respons kosong / negara tidak ditemukan
        echo "<br><span style='color:red;'>Negara tidak ditemukan!</span>";
        echo "<br><i>Catatan: Gunakan bahasa Inggris (contoh: japan, germany, indonesia).</i>";
    }
}
?>