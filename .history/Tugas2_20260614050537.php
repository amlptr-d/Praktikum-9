<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    
    // GANTI API: Menggunakan API alternatif yang lebih ringan dan stabil
    $url = "https://open-api.xyz/api/countries/name/" . $keyword;

    // CARA ALTERNATIF ANTI-GAGAL: Tanpa cURL yang panjang dan ribet
    // Kita buat bypass keamanan SSL lewat context stream PHP agar tidak diblokir XAMPP
    $arrContextOptions = [
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false,
        ],
    ];
    
    // Langsung tarik data JSON dalam 1 baris perintah singkat
    $response = @file_get_contents($url, false, stream_context_create($arrContextOptions));

    if ($response !== false) {
        // Terjemahkan JSON menjadi Object PHP
        $result = json_decode($response);

        // Periksa apakah status datanya sukses/ada dari API
        if (isset($result->status) && $result->status == "success" && isset($result->data[0])) {
            
            $neg = $result->data[0];

            echo "<br><b>Hasil Pencarian Negara:</b><br>";
            echo "Nama Negara: " . $neg->name . "<br>";
            echo "Ibu Kota: " . $neg->capital . "<br>";
            echo "Benua: " . $neg->continent . "<br>";
            echo "Populasi: " . number_format($neg->population) . " Jiwa<br>";
            echo "Bendera: <br><img src='" . $neg->flag . "' width='140' style='border:1px solid #ccc; margin-top:5px;'>";
            
        } else {
            echo "<br><span style='color:red;'>Negara tidak ditemukan! Gunakan bahasa Inggris (contoh: japan, indonesia).</span>";
        }
    } else {
        echo "<br><span style='color:red;'>Gagal terhubung ke server API. Periksa koneksi internetmu.</span>";
    }
}
?>