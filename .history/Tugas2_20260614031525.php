<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
if (isset($_GET['negara']) && $_GET['negara'] != "") 
{ 
    $negara = urlencode($_GET['negara']); 
    
    // Kita pakai endpoint v3.1 resmi dari Open Countries Mirror (Lebih stabil)
    $url = "https://opencountries.pages.dev/api/name/" . $negara . ".json"; 
    
    // --- PROSES CURL (Sesuai Praktikum 9 Halaman 10 di Modul) ---
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
    // Tambahkan User-Agent supaya server API tidak memblokir XAMPP kamu
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    
    $response = curl_exec($curl);
    curl_close($curl);
    // -------------------------------------------------------------
    
    if ($response !== false) {
        $data = json_decode($response); 
        
        // Cek apakah data berhasil di-decode dan ada isinya
        if (is_array($data) && isset($data[0])) {
            // Menampilkan informasi negara sesuai Tugas 2
            echo "<h2>" . htmlspecialchars($data[0]->name->common) . "</h2>";
            echo "Ibu Kota : " . (isset($data[0]->capital[0]) ? htmlspecialchars($data[0]->capital[0]) : '-') . "<br>";
            echo "Wilayah : " . htmlspecialchars($data[0]->region) . "<br>";
            echo "Populasi : " . number_format($data[0]->population) . " Jiwa<br>";
        } else {
            echo "<br><b style='color:red;'>Negara tidak ditemukan!</b> Gunakan bahasa Inggris (Contoh: <i>indonesia, japan, germany</i>).";
        }
    } else {
        echo "<br><b style='color:red;'>Koneksi internet bermasalah atau API down.</b>";
    }
}
?>