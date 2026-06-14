<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas 3 - Katalog Produk Sesuai API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2 class="text-center mb-4 fw-bold">Katalog Produk Online</h2>

    <div class="row">
        <?php
        // URL API Fake Store
        $url = "https://fakestoreapi.com/products";

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($curl);
        curl_close($curl);

        // Mengubah string JSON menjadi Object PHP
        $products = json_decode($response);

        // Memastikan datanya ada dan berbentuk array sebelum di-looping
        if (is_array($products)) {
            foreach ($products as $product) {
            ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        
                        <div class="p-3 text-center" style="height: 200px;">
                            <img src="<?= $product->image; ?>" class="card-img-top" style="max-height: 100%; object-fit: contain;">
                        </div>
                        
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="card-title fw-bold" style="min-height: 40px; font-size: 0.95rem;"><?= $product->title; ?></h6>
                            </div>
                            
                            <div class="mt-2">
                                <p class="card-text text-danger fw-bold mb-1">$<?= $product->price; ?></p>
                                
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