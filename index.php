<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.jpg" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      :root {
        --cream: #f7ecd6;
      }
      html {
        scroll-behavior: smooth;
      }
      section {
        scroll-margin-top: 56px;
      }
      .bg-cream {
        background-color: var(--cream);
      }
      .navbar {
        background-color: #fffdf8 !important;
      }
      #hero img {
        width: 220px;
        height: 300px;
        object-fit: cover;
        border-radius: 0.25rem;
      }
      #article .card-img-top {
        height: 220px;
        object-fit: cover;
      }
      #scrollTopBtn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: none;
        z-index: 1000;
      }
      [data-bs-theme="dark"] .bg-cream {
        background-color: #343a40;
      }
      [data-bs-theme="dark"] .navbar {
        background-color: #212529 !important;
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#hero">Dunia Nailong</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#article">Deskripsi</a></li>
            <li class="nav-item"><a class="nav-link" href="#series">Series</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
            <li class="nav-item ms-lg-2 mb-2 mb-lg-0">
              <button id="btnDark" class="btn btn-dark" title="Dark" aria-label="Dark">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
            </li>
            <li class="nav-item ms-1 mb-2 mb-lg-0">
              <button id="btnLight" class="btn btn-danger" title="Light" aria-label="Light">
                <i class="bi bi-brightness-high"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="bg-cream">
      <div class="container-fluid p-0">
        <div class="row g-0 flex-row-reverse" style="min-height: 80vh">
          <div class="col-md-6 position-relative" style="min-height: 300px">
            <img
              src="img/nailong.jpg"
              alt="Karakter Nailong"
              class="position-absolute top-0 start-0 w-100 h-100"
              style="object-fit: cover; border-radius: 0"
            />
          </div>
          <div class="col-md-6 d-flex align-items-center p-5">
            <div>
              <h1 class="fw-bold display-5">Nailong, Naga Kuning yang Menggemaskan</h1>
              <h4 class="lead fs-4">
                Kenalan dengan Nailong, karakter kartun 3D berbentuk naga kuning
                yang bulat dan lucu, dari asal-usulnya, sahabatnya Xiao Qi, sampai
                berbagai series, komik, dan meme yang membuatnya viral.
              </h4>
              <p id="tanggal-jam" class="small mb-0"></p>
              <a href="#article" class="btn btn-dark btn-lg mt-3">Kenali Nailong</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">deskripsi nailong</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);
          // print_r($hasil); // dipakai untuk cek hasil query (langkah 6)

          while ($row = $hasil->fetch_assoc()) {
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>" />
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= $row['judul'] ?></h5>
                <p class="card-text">
                  <?= $row['isi'] ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- series begin -->
    <section id="series" class="text-center p-5 bg-cream">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">series nailong</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100">
              <img src="img/nailong7.jpeg" class="card-img-top" style="height: 220px; object-fit: cover" alt="Animasi pendek Nailong" />
              <div class="card-body">
                <h5 class="card-title fw-bold">Animasi Pendek "Nailong"</h5>
                <p class="card-text">
                  Series utamanya berupa animasi video pendek buatan Seventh Impression. Nailong dan Xiao Qi menjalani keseharian yang kocak, lalu berkembang menjadi episode berdurasi lebih panjang dengan tambahan episode spesial.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <img src="img/nailong8.jpg" class="card-img-top" style="height: 220px; object-fit: cover" alt="Nailong dan Xiao Qi melawan Baobaolong" />
              <div class="card-body">
                <h5 class="card-title fw-bold">Nailong dan Xiao Qi: Pertarungan Besar Melawan Baobaolong</h5>
                <p class="card-text">
                  Karya ini bercerita tentang Nailong dan Xiao Qi yang hidup bersama di sebuah desa yang indah, lalu menghadapi petualangan baru yang seru bersama-sama.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <img src="img/nailong9.jpeg" class="card-img-top" style="height: 220px; object-fit: cover" alt="Komik Nailong" />
              <div class="card-body">
                <h5 class="card-title fw-bold">Komik Nailong</h5>
                <p class="card-text">
                  Buku komik pertamanya memuat lebih dari empat puluh cerita sehari-hari, seperti belajar naik sepeda, menahan godaan makanan demi diet, belajar dialek dari Xiao Qi, dan belajar mencuci kaus kaki.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- series end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide mx-auto" data-bs-ride="carousel" style="max-width: 720px">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="3" aria-label="Slide 4"></button>
          </div>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/nailong1.jpg" class="d-block w-100" alt="Nailong" />
            </div>
            <div class="carousel-item">
              <img src="img/nailong2.jpeg" class="d-block w-100" alt="Nailong dan Xiao Qi" />
            </div>
            <div class="carousel-item">
              <img src="img/nailong3.jpg" class="d-block w-100" alt="Stiker Nailong" />
            </div>
            <div class="carousel-item">
              <img src="img/nailong4.jpg" class="d-block w-100" alt="Merchandise Nailong" />
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- footer begin -->
    <footer class="text-center p-5 bg-cream">
      <div>
        <a href="https://www.instagram.com/arielmufa?cplk=eGNxaTltOWp4Ym83" target="_blank" rel="noopener noreferrer" class="text-decoration-none" aria-label="Instagram">
          <i class="bi bi-instagram h2 p-2 text-body"></i>
        </a>
        <a href="https://x.com/arielu51871?s=11" target="_blank" rel="noopener noreferrer" class="text-decoration-none" aria-label="Twitter / X">
          <i class="bi bi-twitter h2 p-2 text-body"></i>
        </a>
        <a href="https://wa.me/6285142660299" target="_blank" rel="noopener noreferrer" class="text-decoration-none" aria-label="WhatsApp">
          <i class="bi bi-whatsapp h2 p-2 text-body"></i>
        </a>
      </div>
      <div>Aril Mufatikhatus Sakdiyah &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <button id="scrollTopBtn" class="btn btn-danger" title="Kembali ke atas" aria-label="Kembali ke atas">
      <i class="bi bi-arrow-up"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      function tampilWaktu() {
        const d = new Date();
        const tanggal = d.getDate() + "/" + (d.getMonth() + 1) + "/" + d.getFullYear();
        const jam =
          String(d.getHours()).padStart(2, "0") + ":" +
          String(d.getMinutes()).padStart(2, "0") + ":" +
          String(d.getSeconds()).padStart(2, "0");
        document.getElementById("tanggal-jam").innerHTML = tanggal + " " + jam;
      }
      tampilWaktu();
      setInterval(tampilWaktu, 1000);

      const scrollBtn = document.getElementById("scrollTopBtn");
      window.addEventListener("scroll", function () {
        scrollBtn.style.display = window.scrollY > 200 ? "block" : "none";
      });
      scrollBtn.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      const htmlEl = document.documentElement;
      document.getElementById("btnDark").addEventListener("click", function () {
        htmlEl.setAttribute("data-bs-theme", "dark");
      });
      document.getElementById("btnLight").addEventListener("click", function () {
        htmlEl.setAttribute("data-bs-theme", "light");
      });
    </script>
  </body>
</html>