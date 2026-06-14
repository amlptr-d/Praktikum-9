<form action="" method="GET">
    <input type="text" name="negara" placeholder="Masukkan nama negara..." required>
    <button type="submit">Cari</button>
</form>

<?php
// 1. PERBAIKAN: Jalankan API HANYA jika tombol Cari sudah diklik
if (isset($_GET['negara']) && !empty($_GET['negara'])) {
    
    $keyword = urlencode($_GET['negara']);
    
    // 2. PERBAIKAN: URL API digabung dengan keyword pencarian user
    $url = "https://restcountries.com/v3.1/name/" . $keyword;

    // Proses cURL resmi sesuai halaman 10 modul
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
    
    // Tambahan wajib agar XAMPP lokal tidak memblokir HTTPS
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($curl);
    curl_close($curl);

    // Mengubah JSON menjadi Object (Sesuai Praktikum 6)
    $data = json_decode($response);

    // 3. PERBAIKAN: Pastikan datanya ada (is_array) sebelum mengambil indeks [0]
    if (is_array($data) && isset($data[0])) {
        
        // --- INI KODE ASLI KAMU (Sudah Benar & Berhasil Jalan) ---
        echo "Nama Negara: " . $data[0]->name->common . "<br>";
        echo "Populasi : " . number_format($data[0]->population) . " Jiwa";
        // ---------------------------------------------------------
        
    } else {
        echo "Negara tidak ditemukan!";
    }
}
?>