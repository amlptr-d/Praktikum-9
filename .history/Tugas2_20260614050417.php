<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara (Inggris)..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    
    // Menggunakan API v3.1 yang merupakan standar aktif saat ini
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    // --- PROSES CURL (MURNI SESUAI MODUL HALAMAN 10) ---
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    
    // BYPASS SSL: Mengatasi masalah utama XAMPP lokal yang suka memblokir HTTPS
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);

    // DETEKTOR ERROR: Jika kurir cURL gagal terhubung ke internet/API
    if (curl_errno($curl)) {
        $error_msg = curl_error($curl);
        echo "<br><b style='color:red;'>cURL Error:</b> " . $error_msg;
        echo "<br><i>Saran: Periksa koneksi internet atau matikan antivirus/firewall yang memblokir XAMPP.</i>";
        curl_close($curl);
        exit;
    }

    curl_close($curl);
    // ---------------------------------------------------

    // Menerjemahkan JSON menjadi Object PHP
    $data = json_decode($response);

    // MEMASTIKAN DATA ADA DAN BERBENTUK ARRAY
    if (is_array($data) && isset($data[0])) {
        
        // Mengambil objek negara pada indeks pertama [0]
        $neg = $data[0];
        
        echo "<br><b>Proses API Berhasil.</b><br>";
        echo "Nama Negara: " . $neg->name->common . "<br>";
        echo "Nama Resmi: " . $neg->name->official . "<br>";
        echo "Region/Benua: " . $neg->region . "<br>";
        echo "Populasi : " . number_format($neg->population) . " Jiwa<br>";
        echo "Bendera: <br><img src='" . $neg->flags->png . "' width='150' style='border: 1px solid #ccc; mt-2'>";
        
    } else {
        // Jika respons dari API bukan array (misal nama negara typo/salah)
        echo "<br><span style='color:red;'>Negara '" . htmlspecialchars($_GET['negara']) . "' tidak ditemukan!</span>";
        echo "<br><i>Catatan: Gunakan nama negara dalam bahasa Inggris (contoh: japan, germany, indonesia).</i>";
    }
}
?>