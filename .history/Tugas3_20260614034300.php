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
        // SOLUSI: Menggunakan HTTP biasa lewat proxy mirror agar lolos dari blokir SSL XAMPP
        $url = "http://api.allorigins.win/raw?url=https://fakestoreapi.com/products";

        // --- PROSES CURL (Murni sesuai Praktikum 9 Halaman 10) ---
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
        
        // Mematikan verifikasi SSL agar XAMPP lokal tidak memblokir
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($curl);
        curl_close($curl);
        // ---------------------------------------------------------

        // Mengubah JSON menjadi Object (Murni sesuai Praktikum 9 Halaman 10)
        $products = json_decode($response);

        // Validasi: Jika data ada dan berupa array, baru lakukan looping
        if (is_array($products)) {
            foreach ($products as $product) {
            ?>
                <div class="col-md-3 mb-4">
                    
                    <div class="card h-100">
                        <img src="<?= $product->image ?>" class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                        
                        <div class="card-body">
                            <h5 class="card-title text-truncate" style="font-size: 1rem;"><?= $product->title ?></h5>
                            
                            <p class="card-text text-danger fw-bold">$<?= $product->price ?></p>
                        </div>
                    </div>

                </div>
            <?php
            }
        } else {
            // Pesan informatif jika koneksi ke server API diblokir oleh jaringan/laptop
            echo "<div class='col-12 text-center'><div class='alert alert-warning'>Gagal memuat data dari API. Pastikan laptop terhubung ke internet.</div></div>";
        }
        ?>
    </div>

</body>
</html>