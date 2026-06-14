<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
if (isset($_GET['negara']) && $_GET['negara'] != "") 
{ 
    $negara = urlencode($_GET['negara']); 
    
    // SOLUSI: Menggunakan API alternatif open API yang aktif & strukturnya mirip modul
    $url = "https://opencountries.pages.dev/api/name/" . $negara . ".json"; 
    
    // Ambil data JSON 
    $response = @file_get_contents($url); 
    $data = json_decode($response); 
    
    // Cek apakah data berhasil didapatkan
    if ($data !== null && isset($data[0])) {
        
        // Menampilkan informasi negara sesuai instruksi Tugas 2
        echo "<h2>" . $data[0]->name->common . "</h2>";
        echo "Ibu Kota : " . $data[0]->capital[0] . "<br>";
        echo "Wilayah : " . $data[0]->region . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . " Jiwa<br>";
        
    } else {
        echo "<br><b style='color:red;'>Negara tidak ditemukan!</b> Gunakan bahasa Inggris (Contoh: <i>indonesia, japan, germany</i>).";
    }
}
?>