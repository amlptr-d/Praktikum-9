<?php
$url = "https://fakestoreapi.com/products";

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// Tambahan bypass SSL agar koneksi HTTPS tidak diblokir XAMPP
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
// Identitas agar API tidak memblokir request kita
curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0');

$response = curl_exec($curl);
curl_close($curl);

// Ubah JSON menjadi object
$products = json_decode($response);

// --- PERBAIKAN: Tambahkan pengecekan ini agar tidak error jika data kosong ---
if ($products === null || !is_array($products)) {
    echo "<div class='alert alert-danger'>Gagal mengambil data dari API. Periksa koneksi internet atau coba lagi nanti.</div>";
} else {
    // Baru lakukan foreach kalau datanya benar-benar ada
    foreach ($products as $product) {
        ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="<?= htmlspecialchars($product->image) ?>" class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                <div class="card-body">
                    <h5 class="card-title text-truncate" style="font-size: 1rem;"><?= htmlspecialchars($product->title) ?></h5>
                    <p class="card-text text-danger fw-bold">$<?= number_format($product->price, 2) ?></p>
                </div>
            </div>
        </div>
        <?php
    }
}
?>