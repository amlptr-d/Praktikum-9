<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    // Mengamankan input teks user untuk URL
    $keyword = urlencode($_GET['negara']);
    
    // 1. SOLUSI UTAMA: Menggunakan endpoint v3.1 yang aktif dan stabil
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
    
    // 2. TAMBAHAN WAJIB: Agar XAMPP di laptop tidak memblokir request HTTPS
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);

    // Mengubah hasil JSON menjadi Object PHP
    $data = json_decode($response);

    // Memastikan datanya ada dan berupa array sebelum diambil indeks [0]
    if (is_array($data) && isset($data[0])) {
        
        echo "<br><b>Proses API Sukses:</b><br>";
        echo "Nama Negara: " . $data[0]->name->common . "<br>";
        echo "Nama Resmi: " . $data[0]->name->official . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . " Jiwa<br>";
        echo "Bendera: <br><img src='" . $data[0]->flags->png . "' width='150' style='border:1px solid #ccc;'>";
        
    } else {
        // Jika data dari API kosong atau negara salah ketik
        echo "<br><span style='color:red;'>Negara tidak ditemukan! Coba gunakan nama dalam bahasa Inggris.</span>";
    }
}
?>