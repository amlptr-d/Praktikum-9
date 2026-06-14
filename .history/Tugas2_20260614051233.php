<form action="" method="GET">
    <input type="text" name="negara" placeholder="Cari nama negara (Inggris)..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    // URL API yang digunakan
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    // Trik Bypass SSL agar XAMPP tidak memblokir koneksi
    $context = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
    
    // Mengambil data (Menggantikan fungsi cURL yang sering error)
    $response = @file_get_contents($url, false, $context);

    if ($response !== false) {
        $data = json_decode($response);

        // Validasi data (Sesuai Praktikum 6)
        if (is_array($data) && isset($data[0])) {
            $neg = $data[0];
            
            echo "<br><b>Hasil Pencarian:</b><br>";
            echo "Nama Negara: " . $neg->name->common . "<br>";
            echo "Populasi: " . number_format($neg->population) . " Jiwa<br>";
            echo "Bendera: <br><img src='" . $neg->flags->png . "' width='100' style='border:1px solid #ccc;'>";
        } else {
            echo "<br><span style='color:red;'>Negara tidak ditemukan!</span>";
        }
    } else {
        echo "<br><span style='color:red;'>Gagal terhubung ke API. Coba cek internetmu.</span>";
    }
}
?>