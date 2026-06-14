<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas 3 - Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2 class="text-center mb-4">Katalog Produk Online</h2>

    <div class="row">
        <?php
        // API sesuai modul Halaman 11 (Tugas 3)
        [cite_start]$url = "https://fakestoreapi.com/products"; [cite: 280]

        // --- PROSES CURL (Murni sesuai Praktikum 9 Halaman 10) ---
        [cite_start]$curl = curl_init(); [cite: 253, 254]
        [cite_start]curl_setopt($curl, CURLOPT_URL, $url); [cite: 255, 256, 257, 258]
        [cite_start]curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); [cite: 260, 262, 263, 264]
        
        // Tambahan bypass SSL wajib di XAMPP agar data internetnya mau muncul
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        [cite_start]$response = curl_exec($curl); [cite: 265, 266]
        [cite_start]curl_close($curl); [cite: 267]
        // ---------------------------------------------------------

        // Mengubah JSON menjadi Object (Murni sesuai Praktikum 9 Halaman 10)
        [cite_start]$products = json_decode($response); [cite: 268, 269]

        // Looping data (Murni sesuai Praktikum 4 Halaman 6)
        [cite_start]foreach ($products as $product) [cite: 152]
        [cite_start]{ [cite: 153]
        ?>
            <div class="col-md-3 mb-4">
                
                <div class="card h-100">
                    [cite_start]<img src="<?= $product->image ?>" class="card-img-top p-3" style="height: 200px; object-fit: contain;"> [cite: 156]
                    
                    <div class="card-body">
                        [cite_start]<h5 class="card-title text-truncate" style="font-size: 1rem;"><?= $product->title ?></h5> [cite: 157]
                        
                        [cite_start]<p class="card-text text-danger fw-bold">$<?= $product->price ?></p> [cite: 158]
                    </div>
                </div>

            </div>
        <?php
        [cite_start]} [cite: 161]
        ?>
    </div>

</body>
</html>