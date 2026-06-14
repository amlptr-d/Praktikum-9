<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
// PERBAIKAN: Pastikan parameter 'negara' sudah ada DAN tidak kosong
if(isset($_GET['negara']) && $_GET['negara'] != "") 
{ 
    $negara = $_GET['negara']; 
    $url = "https://restcountries.com/v3.1/name/" . $negara; 
    
    $response = file_get_contents($url); 
    $data = json_decode($response); 
    
    // Menampilkan informasi negara
    echo "<h2>" . $data[0]->name->common . "</h2>"; [cite: 206, 207]
    echo "Ibu Kota : " . $data[0]->capital[0] . "<br>";
    echo "Wilayah : " . $data[0]->region . "<br>";
    echo "Populasi : " . number_format($data[0]->population) . "<br>"; [cite: 208, 209]
}
?>