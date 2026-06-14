<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
if (isset($_GET['negara']) && $_GET['negara'] != "") 
{ 
    $negara = $_GET['negara']; 
    
    // Solusi: Pakai endpoint /v2/ yang datanya stabil berbentuk Array langsung
    $url = "https://restcountries.com/v2/name/" . $negara; 
    
    // Ambil data JSON dan redam error jika salah ketik negara
    $response = @file_get_contents($url); 
    $data = json_decode($response); 
    
    // Pastikan data yang kembali berupa Array (Negara ditemukan)
    if (is_array($data) && isset($data[0])) {
        
        // Menampilkan informasi negara sesuai format simpel tugas no 2
        echo "<h2>" . $data[0]->name . "</h2>";
        echo "Ibu Kota : " . $data[0]->capital . "<br>";
        echo "Wilayah : " . $data[0]->region . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . "<br>";
        
    } else {
        echo "<br><b style='color:red;'>Negara tidak ditemukan!</b> Gunakan bahasa Inggris (Contoh: <i>indonesia, japan, germany</i>).";
    }
}
?>