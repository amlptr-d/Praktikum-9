<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required>
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    $keyword = urlencode($_GET['negara']);
    
    // URL API TERBARU (Mengganti URL lama yang kadaluarsa)
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
    // Bypass SSL agar tidak diblokir XAMPP
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);

    // Mengubah JSON jadi Object
    $data = json_decode($response);

    // Pengecekan agar tidak error
    if (is_array($data) && isset($data[0])) {
        echo "<br>Nama Negara: " . $data[0]->name->common . "<br>";
        echo "Populasi: " . number_format($data[0]->population) . " Jiwa";
    } else {
        echo "<br>Negara tidak ditemukan!";
    }
}
?>