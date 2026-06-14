<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    
    // 1. DISINI PERBAIKANNYA: Pakai v3.1
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
    
    // 2. TAMBAHAN WAJIB: Biar XAMPP di laptop tidak memblokir HTTPS API
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response);

    // Pastikan data berupa array dan indeks ke-0 ada sebelum dipanggil
    if (is_array($data) && isset($data[0])) {
        
        // Output ringkas sesuai kodemu
        echo "<br>Proses API.<br>";
        echo "Nama Negara: " . $data[0]->name->common . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . " Jiwa";
        
    } else {
        echo "<br>Negara tidak ditemukan!";
    }
}
?>