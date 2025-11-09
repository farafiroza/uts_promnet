<?php
 $semua_produk =[
    ["nama_produk" => "Lampu Meja Gabus",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 100.000",
     "image_path" => "img/lampu.jpeg"
    ],

    ["nama_produk" => "Nakas Kayu Minimalis",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 100.000",
     "image_path" => "img/minilemari.jpeg"
    ],
    
    ["nama_produk" => "Jemuran Pakaian Kayu Lipat",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 327.000",
     "image_path" => "img/gantungan.jpeg"
    ],

    ["nama_produk" => "Pot Tanaman Karakter",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 75.000",
     "image_path" => "img/potchara.jpeg"
    ],

    ["nama_produk" => "Rak Mantel/Pohon Baju",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 275.000",
     "image_path" => "img/rakbaju.jpeg"
    ],

    ["nama_produk" => "Lilin Aromaterapi",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 97.000",
     "image_path" => "img/lilinaroma.jpeg"
    ],

    ["nama_produk" => "Kursi Lesahan Kayu Minimalis",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 300.000",
     "image_path" => "img/kursilesehan.jpeg"
    ],

    ["nama_produk" => "Gantungan Kunci Dinding Keramik Kucing",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 130.000",
     "image_path" => "img/kucinggantung.jpeg"
    ],

    ["nama_produk" => "Cat House Side Table",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 470.000",
     "image_path" => "img/mejakucing.jpeg"
    ],

    ["nama_produk" => "Vas Bunga Artistik",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 330.000",
     "image_path" => "img/potaesth.jpeg"
    ],
    
    ["nama_produk" => "Organizer Dinding Perkakas Dapur",
     "Kategori" => "Furnitur",
     "harga" => "Rp. 130.000",
     "image_path" => "img/sakudapur.jpeg"
    ],

    ["nama_produk" => "Eyewear Display Dish",
     "Kategori" => "Aksesori dan Dekorasi",
     "harga" => "Rp. 170.000",
     "image_path" => "img/tempatkcmt.jpeg"
    ]
 ]
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komorebi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<!-- NAVBAR START -->
    <nav class="navbar fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand ms-5 bold fst-italic" href="#">Komorebi</a>
  </div>
</nav>
<!-- NAVBAR END -->

<!-- SECTION WELCOME START -->
 <section id="welcome" class ="p-5 text-center text-sm-start">
    <div class="container">
        <h3 class="Sapaan text-center m-3 mb-1">Welcome to the Komorebi Gallery. </h3>
        <p class=" Sub-Sapaan text-center mt-0"> Temukan cahaya yang menyentuh ruang Anda.</p>
        <div class="d-flex justify-content-center mb-2">
            <div  aria-label="Basic outlined example">
                <button type="button" class="btn btn-outline-success me-1" onclick="filterProducts('Semua')" >Tampilkan semua</button>
                <button type="button" class="btn btn-outline-success me-1" onclick="filterProducts('Furnitur')" >Furnitur</button>
                <button type="button" class="btn btn-outline-success me-1" onclick="filterProducts('Aksesori dan Dekorasi')" >Aksesoris dan Dekorasi</button>
            </div>
        </div>
     </div>
 </section>
<!-- SECTION WELCOME END -->

<!-- SECTION PRODUK START -->
<section id="product" class="p-5">
      <div class="row row-cols-1 row-cols-md-3 g-4" id="productContainer">
        <?php foreach($semua_produk as $produk): ?>
        <div class="col product-item" data-kategori="<?php echo $produk['Kategori']; ?>">
          <div class="card h-100">
            <img src="<?php echo $produk['image_path']; ?>" class="card-img-top" alt=" 
            <?php echo $produk['nama_produk']; ?>" style="height: 250px; object-fit: cover;" />
            <div class="card-body">
              <h5 class="card-title"><?php echo $produk['nama_produk']; ?></h5>
              <p class="card-text">
                <strong>Kategori:</strong> <?php echo $produk['Kategori']; ?><br>
                <strong>Harga:</strong> <?php echo $produk['harga']; ?>
              </p>
              <button class="btn btn-success btn-sm" onclick="tambahKeKeranjang('<?php echo $produk['nama_produk']; ?>', 
              '<?php echo $produk['harga']; ?>', '<?php echo $produk['image_path']; ?>')">Tambah ke Keranjang</button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<!-- SECTION PRODUK END -->

<!-- SECTION KERANJANG START -->
  <section id="keranjang" class="p-5">
      <div class="container">
        <h5 class="mb-4 semibold">Keranjang Belanja</h5>
        <div id="keranjangContainer">
          <p class="text-muted">Keranjang belanja kosong</p>
        </div>
      </div>
</section>
<!-- SECTION KERANJANG END -->

<!-- FOOTER START -->
    <footer class="p-5 mt-0 text-center">
      <div>
        <i class="h4 bi bi-instagram"></i>
        <i class="h4 bi bi-facebook"></i>
        <i class="h4 bi bi-whatsapp"></i>
      </div>
      <p>Copyright &copy;Komorebi</p>
    </footer>
 <!-- FOOTER END -->

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>
