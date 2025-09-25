<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Kunjungi - Ulasan</title>
  <link rel="stylesheet" href="vendors/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="vendors/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="vendors/themify-icons/themify-icons.css">
  <link rel="stylesheet" href="vendors/linericon/style.css">
  <link rel="stylesheet" href="vendors/owl-carousel/owl.theme.default.min.css">
  <link rel="stylesheet" href="vendors/owl-carousel/owl.carousel.min.css">
  <link rel="stylesheet" href="vendors/flat-icon/font/flaticon.css">
  <link rel="stylesheet" href="vendors/nice-select/nice-select.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="">

  <!--================ Header =================-->
  <header class="header_area">
    <div class="main_menu">
      <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container box_1620 justify-content-center">
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="nav navbar-nav menu_nav">
              <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li> 
              <li class="nav-item"><a class="nav-link" href="produk.php">Paket Wisata</a></li> 
              <li class="nav-item"><a class="nav-link" href="destinasi.php">Informasi Destinasi</a></li> 
              <li class="nav-item"><a class="nav-link" href="kegiatan.php">Kumpulan Kegiatan</a></li> 
              <li class="nav-item active"><a class="nav-link" href="ulasan.php">Ulasan</a></li> 
            </ul>
          </div> 
        </div>
      </nav>
    </div>
  </header>
  <!--================ Header =================-->

  <!--================ Ulasan =================-->
    <section class="section-padding bg-gray">
    <div class="container">
      <div class="section-intro text-center pb-90px">
        <h2>Ulasan Pengguna</h2>
        Pengalaman tak terlupakan! Batam menawarkan banyak kegiatan seru dan unik yang membuat setiap momen terasa istimewa. Beragam aktivitas menarik siap dinikmati kapan saja!      </div>

      <!-- Tempat ulasan pengguna -->
      <div id="user-reviews">

        <!-- Default Komentar -->
        <div class="review">
          <h4>Dimas</h4>
          <p><small>Tanggal: 12 September 2024</small></p>
          <p>Seru banget, rekomendasi ambil paket jelajah eksplorasi!</p>
        </div>
        <hr>
        <div class="review">
          <h4>Maya</h4>
          <p><small>Tanggal: 15 September 2024</small></p>
          <p>Selalu keren service dan rekomendasi buat destinasinya!</p>
        </div>
        <hr>
        <div class="review">
          <h4>Chandra</h4>
          <p><small>Tanggal: 18 September 2024</small></p>
          <p>Capek sih, tapi seneng banget ikutin semua kegiatannya. Gak diburu-buruin juga kayak travel yang lain. Sukses selalu!</p>
        </div>
      </div>
      <br/>

      <!-- Form menambahkan ulasan -->
      <div class="review-form">
        <h4>Tambahkan Ulasan Anda</h4>
        <form id="review-form">
          <div class="form-group">
            <label for="user-name">Nama Pengguna</label>
            <input type="text" class="form-control" id="user-name" placeholder="Masukkan nama Anda" required>
          </div>
          <div class="form-group">
            <label for="review-date">Tanggal Ulasan</label>
            <input type="date" class="form-control" id="review-date" required>
          </div>
          <div class="form-group">
            <label for="review-comment">Komentar</label>
            <textarea class="form-control" id="review-comment" rows="4" placeholder="Tulis ulasan Anda" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
        </form>
      </div>

    </div>
  </section>
  <!--================ Ulasan =================-->

  <!-- ================ Footer ================= -->
  <footer class="footer-area">
    <div class="container">
      <div class="row">
        <div class="col-lg-3  col-md-6 col-sm-6">
          <div class="single-footer-widget">
            <h6>Portal Wisata Generasi Petualang Batam</h6>
            <p>
            Selamat datang di Portal Wisata Generasi Petualang Batam, tempatnya para petualang muda menemukan destinasi seru dan spot-spot hits di Batam! Kami siap menemani setiap langkah petualanganmu.</p>
          </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="single-footer-widget">
            <h6>Navigasi Link</h6>
            <div class="row">
              <div class="col">
                <ul>
                  <li><a href="index.php">Beranda</a></li>
                  <li><a href="produk.php">Paket Wisata</a></li>
                  <li><a href="destinasi.php">Informasi Destinasi</a></li>
                  <li><a href="kegiatan.php">Kumpulan Kegiatan</a></li>
                  <li><a href="ulasan.php">Ulasan</a></li>
                </ul>
              </div>
            </div>							
          </div>
        </div>							
      </div>
      <div class="footer-bottom">
        <div class="row align-items-center">
          <p class="col-lg-8 col-sm-12 footer-text m-0 text-center text-lg-left">This website is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://getbootstrap.com/" target="_blank">Bootstrap</a> and <a href="https://colorlib.com" target="_blank">Colorlib</a></p>
          <div class="col-lg-4 col-sm-12 footer-social text-center text-lg-right">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <!-- ================ Footer ================= -->

  <script src="vendors/jquery/jquery-3.2.1.min.js"></script>
  <script src="vendors/bootstrap/bootstrap.bundle.min.js"></script>
  <script src="vendors/owl-carousel/owl.carousel.min.js"></script>
  <script src="vendors/nice-select/jquery.nice-select.min.js"></script>
  <script src="js/jquery.ajaxchimp.min.js"></script>
  <script src="js/mail-script.js"></script>
  <script src="js/skrollr.min.js"></script>
  <script src="js/main.js"></script>

<!-- Script untuk menampilkan ulasan -->
<script>
    document.getElementById('review-form').addEventListener('submit', function(event) {
      event.preventDefault();

      // Ambil nilai dari form
      const userName = document.getElementById('user-name').value;
      const reviewDate = document.getElementById('review-date').value;
      const reviewComment = document.getElementById('review-comment').value;

      // Buat elemen baru untuk ulasan
      const reviewElement = document.createElement('div');
      reviewElement.classList.add('user-review');
      reviewElement.innerHTML = `
        <h5>${userName}</h5>
        <p><small>${reviewDate}</small></p>
        <p>${reviewComment}</p>
        <hr>
      `;

      // Tambahkan ulasan ke bagian ulasan
      document.getElementById('user-reviews').appendChild(reviewElement);

      // Reset form setelah ulasan ditambahkan
      document.getElementById('review-form').reset();
    });
  </script>

</body>
</html>