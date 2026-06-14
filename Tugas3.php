<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas 3 - Katalog Produk Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2 class="text-center mb-4 fw-bold">Katalog Produk Online</h2>

    <div class="row">
        <?php
        // 1. URL API
        $url = "https://fakestoreapi.com/products";

        // 2. Persiapan cURL (Sesuai Praktikum 9 Halaman 10)
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
        // Bypass SSL agar tidak error di localhost
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($curl);
        curl_close($curl);

        // 3. Ubah JSON menjadi Object
        $products = json_decode($response);

        // 4. Looping untuk menampilkan setiap produk
        if (is_array($products)) {
            foreach ($products as $product) {
            ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm position-relative">
                        
                        <span class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1" style="font-size: 0.75rem; border-bottom-left-radius: 8px;">
                            ID: <?= $product->id; ?>
                        </span>
                        
                        <div class="p-3 text-center" style="height: 200px;">
                            <img src="<?= $product->image; ?>" class="card-img-top" style="max-height: 100%; object-fit: contain;">
                        </div>
                        
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-secondary mb-2 text-uppercase" style="font-size: 0.7rem;">
                                    <?= $product->category; ?>
                                </span>

                                <h6 class="card-title fw-bold" style="font-size: 0.95rem; min-height: 40px;"><?= $product->title; ?></h6>
                                
                                <p class="card-text text-muted" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 50px;">
                                    <?= $product->description; ?>
                                </p>
                            </div>
                            
                            <div class="mt-3 pt-2 border-top">
                                <h5 class="text-danger fw-bold mb-1">$<?= $product->price; ?></h5>
                                
                                <small class="text-warning fw-bold" style="font-size: 0.85rem;">
                                    ⭐ <?= $product->rating->rate; ?> 
                                    <span class="text-muted fw-normal">(<?= $product->rating->count; ?> ulasan)</span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
        } else {
            echo "<div class='col-12 text-center'><div class='alert alert-danger'>Gagal memuat data dari API.</div></div>";
        }
        ?>
    </div>

</body>
</html>