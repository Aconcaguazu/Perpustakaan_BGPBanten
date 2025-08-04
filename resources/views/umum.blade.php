<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Perpustakaan BGP Banten</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('umum')}}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('umum')}}/assets/css/fontawesome.css">
    <link rel="stylesheet" href="{{asset('umum')}}/assets/css/templatemo-onix-digital.css">
    <link rel="stylesheet" href="{{asset('umum')}}/assets/css/animated.css">
    <link rel="stylesheet" href="{{asset('umum')}}/assets/css/owl.css">
<!--

TemplateMo 565 Onix Digital

https://templatemo.com/tm-565-onix-digital

-->
<style>
  .book-group {
  display: block; /* Ubah ke block agar buku tampil ke bawah */
}

.detail-list {
  display: flex;
  align-items: flex-start;
  padding: 15px;
  border: 1px solid #ddd;
  margin-bottom: 20px;
  border-radius: 4px;
  background-color: #f9f9f9;
  min-height: 150px; 
  max-height: auto;
  overflow: hidden;
  width: 100%; /* Tambahkan width 100% agar tiap list memenuhi ruang */
}

.detail-list img.book-image {
  width: 100px;
  height: auto;
  margin-right: 15px;
  border-radius: 4px;
  object-fit: cover;
}

</style>
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.html" class="logo">
              <img src="{{asset('umum')}}/assets/images/logoo.png">
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Beranda</a></li>
              <li class="scroll-to-section"><a href="#contact">Presensi Pengunjung</a></li>
              <li class="scroll-to-section"><a href="#about">Jelajahi Koleksi</a></li> 
              <li class="scroll-to-section"><div class="main-blue-button-hover"><a href="/welcome">Login Pemustaka</a></div></li> 
            </ul>        
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="owl-carousel owl-banner">
                <div class="item header-text">
                  <h6>Welcome to Perpustakaan BGP Banten</h6>
                  <h2>Selamat <em>datang di </em> perpustakaan <span>BGP</span>?</h2>
                  <p>Perpustakaan BGP Banten menyediakan berbagai koleksi buku dan sumber belajar untuk mendukung kebutuhan informasi dan penelitian Anda.</p>
                  <div class="down-buttons">
                  </div>
                </div>
                <div class="item header-text">
                  <h6>Presensi Pengunjung</h6>
                  <h2>Catat <em>kehadiranmu</em> di <span>Perpustakaan BGP Banten</span></h2>
                  <p>Pastikan Anda mengisi absensi setiap kali berkunjung untuk memaksimalkan layanan kami. Terima kasih atas partisipasinya.</p>
                  <div class="down-buttons">
                  </div>
                </div>
                <div class="item header-text">
                  <h6>Koleksi buku</h6>
                  <h2>Lihat <em>koleksi</em> buku <span>kami</span></h2>
                  <p>Jelajahi berbagai koleksi buku yang tersedia untuk mendukung kebutuhan belajar dan penelitian Anda. Kami terus memperbarui koleksi agar Anda selalu memiliki akses ke sumber informasi terbaru.</p>
                  <div class="down-buttons">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="contact" class="contact-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-7 align-self-center">
          <div class="section-heading">
            <h2>Harap isi data <em>Pengunjung</em></h2>
            <div id="map">
              <iframe src="https://maps.google.com/maps?q=-6.444995,106.733525&z=20&ie=UTF8&iwloc=&output=embed" width="100%" height="360px" frameborder="0" style="border:0" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <form id="contact" action="/kunjungan" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="nama" id="nama" placeholder="Nama" value="{{ old('nama') }}" autocomplete="on" required>
                  @error('nama')
                  <div class="invalid-feedback">
                      {{ $message }}
                  </div>
                  @enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="nip" id="nip" placeholder="NIP" value="{{ old('nip') }}" autocomplete="on" required>
                  @error('nip')
                  <div class="invalid-feedback">
                      {{ $message }}
                  </div>
                  @enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="subbag" id="subbag" placeholder="Subbag/Seksi/WI" value="{{ old('subbag') }}" required="">
                  @error('subbag')
                  <div class="invalid-feedback">
                      {{ $message }}
                  </div>
                  @enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="date" name="tanggal" id="tanggal" placeholder="Tanggal" value="{{ old('tanggal') }}" required="">
                  @error('tanggal')
                  <div class="invalid-feedback">
                      {{ $message }}
                  </div>
                  @enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="tujuan" id="tujuan" placeholder="Tujuan" value="{{ old('tujuan') }}" required="">
                  @error('tujuan')
                  <div class="invalid-feedback">
                      {{ $message }}
                  </div>
                  @enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="main-button">Submit Request</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="contact-dec">
      <img src="{{asset('umum')}}/assets/images/contact-dec.png" alt="">
    </div>
    <div class="contact-left-dec">
      <img src="{{asset('umum')}}/assets/images/contact-left-dec.png" alt="">
    </div>
  </div>

  <div id="subscribe" class="subscribe">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="inner-content">
            <div class="row">
              <div class="col-lg-10 offset-lg-1">
                <h2>Cari judul buku anda disini</h2>
                <form id="subscribe" role="search" action="/" method="get">
                  <input type="search" aria-label="search" name="search" id="search" placeholder="Cari Judul Buku..." required="">
                  <button type="submit" id="form-submit" class="main-button ">Cari</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="pricing" class="pricing-tables">
    <div class="container">
        <div class="col-lg-12">
          <h2>Daftar Buku</h2>
          <div class="row">
            <div id="book-list" class="row">
              @foreach ($buku->chunk(4) as $group)
                <div class="book-group {{ $loop->first ? 'active' : '' }}">
                  @foreach ($group as $item)
                  <div class="detail-list">
                    <img src="{{ asset('img/' . $item->foto) }}" alt="{{ $item->judul }}" class="book-image">
                    <div class="detail-content">
                      <h4><a href="/buku/{{$item->id}}">{{ $item->judul }}</a></h4>
                      <div class="author">{{ $item->penulis }}</div>
                      <div><b>No. Induk</b>: {{ $item->no_induk }}</div>
                      <div><b>Ketersediaan</b>: {{ $item->copy }} copies available for loan</div>
                      <div><b>Tahun Terbit</b>: {{ $item->tahun_terbit }}</div>
                    </div>
                  </div>
                  @endforeach
                </div>
              @endforeach
            </div>            
            <div class="navigation-buttons">
              <button id="prevBtn">Sebelumnya</button>
              <button id="nextBtn">Selanjutnya</button>
            </div>            
          </div>
        </div>
    </div>
  </div>

  <div class="footer-dec">
    <img src="{{asset('umum')}}/assets/images/footer-dec.png" alt="">
  </div>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          <div class="about footer-item">
            <div class="logo">
              <a href="#"><img src="{{asset('umum')}}/assets/images/logoo.png" alt="Onix Digital TemplateMo"></a>
            </div>
            <a href="#">bgpbanten@gmail.com</a>
            <ul>
              <li><a href="#"><i class="fa fa-facebook"></i></a></li>
              <li><a href="#"><i class="fa fa-twitter"></i></a></li>
              <li><a href="#"><i class="fa fa-instagram"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="services footer-item">
            <h4>Services</h4>
            <ul>
              <li><a href="#">Login Pemustaka</a></li>
              <li><a href="#">Pencarian Buku</a></li>
              <li><a href="#">Persputakaan Managment</a></li>
              <li><a href="#">Website Peminjaman</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="community footer-item">
            <h4>Community</h4>
            <ul>
              <li><a href="#">Persputakaan</a></li>
              <li><a href="#">BBGP Banten</a></li>
              <li><a href="#">Rajin Baca</a></li>
              <li><a href="#">Jendela Duniaku</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="subscribe-newsletters footer-item">
            <h4>Quotes of the day</h4>
            <p> "Makin aku banyak membaca, makin aku banyak berpikir; makin aku banyak belajar, makin aku sadar bahwa aku tak mengetahui apa pun."</p>
            <form action="#" method="get">
              <input type="text" name="email" id="email" pattern="[^ @]@[^ @]" placeholder="BGPBantenOfficial" required="">
              <button type="submit" id="form-submit" class="main-button "><i class="fa fa-paper-plane-o"></i></button>
            </form>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="copyright">
            <p>Perpustakaan BGP Banten 
            <br>
            Designed by <a rel="nofollow" href="https://templatemo.com" title="free CSS templates">WebsiteKu</a></p>
          </div>  
        </div>
      </div>
    </div>
  </footer>


  <!-- Scripts -->
  <script src="{{asset('umum')}}/vendor/jquery/jquery.min.js"></script>
  <script src="{{asset('umum')}}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('umum')}}/assets/js/owl-carousel.js"></script>
  <script src="{{asset('umum')}}/assets/js/animation.js"></script>
  <script src="{{asset('umum')}}/assets/js/imagesloaded.js"></script>
  <script src="{{asset('umum')}}/assets/js/custom.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let currentGroupIndex = 0;
      const groups = document.querySelectorAll('.book-group');
      const totalGroups = groups.length;
  
      // Sembunyikan semua grup buku terlebih dahulu
      groups.forEach(group => group.style.display = 'none');
  
      // Tampilkan grup pertama
      groups[currentGroupIndex].style.display = 'block';
  
      document.getElementById('nextBtn').addEventListener('click', function() {
        groups[currentGroupIndex].style.display = 'none';
        currentGroupIndex = (currentGroupIndex + 1) % totalGroups; // Loop ke grup pertama lagi jika sudah sampai akhir
        groups[currentGroupIndex].style.display = 'block';
      });
  
      document.getElementById('prevBtn').addEventListener('click', function() {
        groups[currentGroupIndex].style.display = 'none';
        currentGroupIndex = (currentGroupIndex - 1 + totalGroups) % totalGroups; // Loop ke grup terakhir jika berada di awal
        groups[currentGroupIndex].style.display = 'block';
      });
    });
  </script>
  
</body>
</html>