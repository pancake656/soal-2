<?php

$produk = [
  [
    "nama" => "The OG Cookie",
    "harga" => 15000,
    "gambar" => "img/ogg.jpg",
    "deskripsi" => "The most iconic OG cookie ala net's bakery."
  ],
  [
    "nama" => "Cookies and Cream & Red Velvet Cookie",
    "harga" => 20000,
    "gambar" => "img/varian.jpg",
    "deskripsi" => "Mood booster if u have a bad day."
  ],
  [
    "nama" => "Red Velvet Milk Pie",
    "harga" => 10000,
    "gambar" => "img/pie.jpg",
    "deskripsi" => "Pie susu bali but Red Velvet flavour."
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Net's Cookie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Net’s Bakery 🍪</a>
    </div>
  </nav>

  <header class="text-center text-white py-5">
    <h1>Hai! Welcome to Net’s Bakery</h1>
    <p>The one and only your mood booster 💖</p>
  </header>

  <section class="container py-5">
    <h2 class="text-center mb-4">Our Product</h2>
    <div class="row g-4">
      <?php foreach ($produk as $item): ?>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="<?= $item['gambar']; ?>" class="card-img-top" alt="<?= $item['nama']; ?>">
            <div class="card-body">
              <h5 class="card-title"><?= $item['nama']; ?></h5>
              <p class="card-text"><?= $item['deskripsi']; ?></p>
              <p class="text-danger fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></p>
              <button class="btn btn-success tambah-btn">Tambah ke Keranjang</button>
              <button class="btn btn-danger batalkan-btn">Batalkan</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <footer class="text-center py-3">
    <p>© 2025 Net’s Cookie | Dibuat oleh Nadiyah Syahidah Almas</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="script.js"></script>
</body>
</html>

