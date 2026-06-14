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
        // Menggunakan URL proxy mirror agar cURL localhost tidak macet
        $url = "http://api.allorigins.win/raw?url=https://fakestoreapi.com/products";

        // --- PROSES CURL (Murni sesuai Praktikum 9 Halaman 10) ---
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($curl);
        curl_close($curl);
        // ---------------------------------------------------------

        // Mengubah JSON menjadi Object (Sesuai Halaman 10)
        $products = json_decode($response);

        // Cek validasi data sebelum looping agar tidak fatal error
        if (is_array($products)) {
            // Looping data (Murni sesuai Praktikum 4 Halaman 6)
            foreach ($products as $product) {
            ?>
                <div class="col-md-3 mb-4">
                    
                    <div class="card h-100 shadow-sm">
                        <div class="p-3 text-center" style="height: 200px;">
                            <img src="<?= $product->image; ?>" class="card-img-top" style="max-height: 100%; object-fit: contain;">
                        </div>
                        
                        <div class="card-body">
                            <h6 class="card-title fw-bold" style="min-height: 40px;"><?= $product->title; ?></h6>
                            <p class="card-text text-danger fw-bold">$<?= $product->price; ?></p>
                        </div>
                    </div>

                </div>
            <?php
            }
        } else {
            echo "<div class='col-12 text-center'><div class='alert alert-warning'>Gagal memuat data dari API.</div></div>";
        }
        ?>
    </div>

</body>
</html>