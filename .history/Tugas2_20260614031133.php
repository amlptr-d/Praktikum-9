<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
if (isset($_GET['negara']) && $_GET['negara'] != "") 
{ 
    $negara = urlencode($_GET['negara']); 
    // Menggunakan endpoint yang lebih stabil/alternatif
    $url = "https://restcountries.com/v2/name/" . $negara; 
    
    // Mengambil data dengan @ untuk menekan error jika terjadi masalah koneksi
    $response = @file_get_contents($url); 
    
    if ($response !== false) {
        $data = json_decode($response); 
        
        // Memastikan data adalah array sebelum mengakses indeks [0]
        if (is_array($data) && isset($data[0])) {
            echo "<h2>" . htmlspecialchars($data[0]->name) . "</h2>";
            echo "Ibu Kota : " . (isset($data[0]->capital) ? htmlspecialchars($data[0]->capital) : '-') . "<br>";
            echo "Wilayah : " . htmlspecialchars($data[0]->region) . "<br>";
            echo "Populasi : " . number_format($data[0]->population) . " Jiwa<br>";
        } else {
            echo "<br><b style='color:red;'>Negara tidak ditemukan!</b>";
        }
    } else {
        echo "<br><b style='color:red;'>Terjadi kesalahan saat menghubungi API.</b>";
    }
}
?>