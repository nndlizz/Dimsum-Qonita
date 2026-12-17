@extends ('pelanggan.layout.app')

@section('content')
    <!-- ============================================================
         FIX 1  SEARCH OVERLAY POPUP
         ============================================================ -->
      <!-- ============================================================
         HERO
         ============================================================ -->
      <section id="hero">
         <div class="hs hs1"></div>
         <div class="hs hs2"></div>
         <div class="hbgtxt">Qonita</div>
         <div class="container">
            <div class="row align-items-center g-5" style="min-height:88vh;">
               <div class="col-lg-6">
                  <div class="hbadge">
                     <div class="hbi"><i class="fas fa-star"></i></div>
                     <span>#1 Jajanan Terfavorit di Purwakarta</span>
                  </div>
                  <h1 class="htitle">Lezat <span class="hl">Terjangkau</span><br/>Untuk setiap momen terbaikmu!</h1>
                  <p class="hdesc">Rasakan cita rasa berani yang dibuat dari bahan-bahan premium. Mulai dari kelembutan tiap gigitan - setiap gigitan adalah petualangan yang layak dinikmati. </p>

                  @php
                     $idPelangganHero = session('pelanggan_id')
                        ?? session('id_pelanggan')
                        ?? \Illuminate\Support\Facades\Auth::guard('pelanggan')->id()
                        ?? \Illuminate\Support\Facades\Auth::id();
                  @endphp

                  @if (empty($idPelangganHero))
                     <div class="mt-3">
                        <a href="{{ route('login') }}" class="btn-red d-inline-flex align-items-center gap-2" style="font-size: 1rem;">
                           <i class="fas fa-file-alt"></i>
                           <span>Ajukan sponsor? Silakan masuk!</span>
                        </a>
                     </div>
                  @endif

                  </div>
                  <div class="hstats d-flex gap-3 flex-wrap mt-4">
                     <div class="hstat"><span class="snum">100<em>+</em></span><small>Pelanggan Senang</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">15<em>+</em></span><small>Pilihan Menu</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">10<em>+</em></span><small>Ahli dalam Bidangnya</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">2<em>th +</em></span><small>Pengalaman</small></div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- MARQUEE -->
      <div class="mqsec">
         <div class="mqtrack">
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Original</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Kukus</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Goreng</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Goreng Keju</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Mentai</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Kuah</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Cake</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Dimsum Platter</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Tahu Bakso</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Wonton Chili Oil</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Gyoza</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Cireng Chili Oil</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Hakau</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Berbagai Minuman</div>
         </div>
      </div>
     
<!-- GALLERY KEGIATAN -->
<section id="category" style="background-color: #FFF4E5; padding: 70px 0;">

    <style>
        #category .gallery-slider {
            position: relative;
        }

        #category .gallery-wrapper {
            display: flex;
            gap: 22px;
            overflow-x: auto;
            padding: 10px 5px 25px;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            scrollbar-width: thin;
            scrollbar-color: #820000 #eadfd2;
        }

        #category .gallery-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        #category .gallery-wrapper::-webkit-scrollbar-thumb {
            background: #820000;
            border-radius: 10px;
        }

        #category .gallery-card {
            flex: 0 0 260px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
            scroll-snap-align: start;
            transition: .3s ease;
        }

        #category .gallery-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 22px rgba(130,0,0,.13);
        }

        #category .gallery-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }

        #category .gallery-content {
            padding: 18px;
            min-height: 145px;
        }

        #category .gallery-content h5 {
            color: #820000;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        #category .gallery-content p {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        #category .gallery-number {
            color: #b99a7b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        #category .gallery-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            width: 45px;
            height: 45px;
            border: none;
            border-radius: 50%;
            background: #820000;
            color: #fff;
            font-size: 28px;
            line-height: 1;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0,0,0,.2);
            transition: .3s ease;
        }

        #category .gallery-arrow:hover {
            background: #a50000;
            transform: translateY(-50%) scale(1.1);
        }

        #category .gallery-arrow.prev {
            left: -18px;
        }

        #category .gallery-arrow.next {
            right: -18px;
        }

        @media (max-width: 576px) {
            #category .gallery-card {
                flex-basis: 240px;
            }

            #category .gallery-arrow.prev {
                left: 0;
            }

            #category .gallery-arrow.next {
                right: 0;
            }
        }
    </style>

    <!-- Gallery -->
    <div class="container">

        <div class="text-center mb-5">
            <span class="slbl">Dokumentasi Kegiatan</span>

            <h2 class="stitle">
                Gallery Kegiatan <span>Qonita Food Store</span>
            </h2>

            <div class="sline"></div>

            <p class="sdesc mx-auto" style="max-width: 550px;">
                Berbagai momen kegiatan, produksi, kolaborasi,
                dan perjalanan Qonita Food Store.
            </p>
        </div>

        <div class="gallery-slider">

            <!-- TOMBOL KIRI -->
            <button class="gallery-arrow prev"
                type="button"
                onclick="document.getElementById('galleryScroll').scrollBy({left: -282, behavior: 'smooth'})">
                ‹
            </button>

            <!-- DAFTAR FOTO DARI DATABASE -->
            <div class="gallery-wrapper" id="galleryScroll">

                @forelse ($galeris as $index => $galeri)

                    <div class="gallery-card">

                        <img
                            src="{{ str_starts_with($galeri->foto, 'uploads/')
                                ? asset($galeri->foto)
                                : asset('storage/' . $galeri->foto) }}"
                            alt="{{ $galeri->judul }}"
                        >

                        <div class="gallery-content">

                            <div class="gallery-number">
                                {{ strtoupper($galeri->kategori ?? 'KEGIATAN') }}
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <h5>{{ $galeri->judul }}</h5>

                            <p>{{ $galeri->deskripsi }}</p>

                        </div>

                    </div>

                @empty

                    <div class="text-center w-100 py-4">
                        <p>Belum ada foto galeri yang tersedia.</p>
                    </div>

                @endforelse

            </div>

            <!-- TOMBOL KANAN -->
            <button class="gallery-arrow next"
                type="button"
                onclick="document.getElementById('galleryScroll').scrollBy({left: 282, behavior: 'smooth'})">
                ›
            </button>

        </div>

        <div class="text-center mt-3">
            <small style="color: #999;">
                <i class="fas fa-arrows-left-right me-1"></i>
                Klik tombol panah atau geser untuk melihat foto lainnya
            </small>
        </div>

    </div>
</section>



<section id="menu">
   <div class="container">

      <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="stitle"> Daftar <span>Menu</span></h2>
            <div class="sline"></div>
      </div>

      {{-- Filter kategori otomatis --}}
      @php
         $kategorisMenu = $produks->pluck('kategori')->filter()->unique('id_kategori');
      @endphp

      <div class="text-center mb-4" data-aos="fade-up">
            <button class="filtbtn active" data-f="all">Semua</button>

            @foreach ($kategorisMenu as $kategori)
               <button class="filtbtn"
                  data-f="kategori-{{ $kategori->id_kategori }}">
                  {{ $kategori->nama_kategori }}
               </button>
            @endforeach
      </div>

      {{-- Daftar produk --}}
      <div class="row g-4" id="mgrid">

            @forelse ($produks as $produk)
               <div class="col-sm-6 col-lg-4 mwrap"
                  data-c="kategori-{{ $produk->id_kategori }}"
                  data-aos="fade-up">

                  <div class="mcard"
                        data-img="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : '' }}"
                        data-title="{{ $produk->nama_produk }}"
                        data-cat="{{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}"
                        data-desc="{{ $produk->deskripsi }}">

                        <div class="mimg">
                            @if ($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}"
                                    alt="{{ $produk->nama_produk }}">
                            @else
                                <img src="{{ asset('img/menu/default.jpg') }}"
                                    alt="Gambar produk">
                            @endif

                            <div class="mhrt">
                                <i class="far fa-heart"></i>
                            </div>
                        </div>

                        <div class="mbody">

                            <div class="mcat">
                                {{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                            </div>

                            <div class="mtit">
                                {{ $produk->nama_produk }}
                            </div>

                            <div class="mdesc">
                                {{ $produk->deskripsi }}
                            </div>

                            {{-- Harga dan cabang --}}
                            <div class="mt-3">
                                <strong style="font-size: .85rem;">
                                    Tersedia di:
                                </strong>

                                @forelse ($produk->cabangs as $cabang)
                                    <div class="d-flex justify-content-between align-items-center mt-2"
                                        style="font-size: .85rem;">

                                        <span>{{ $cabang->nama_cabang }}</span>

                                        <strong style="color: #820000;">
                                            Rp {{ number_format($cabang->pivot->harga, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                @empty
                                    <div class="text-muted mt-2"
                                        style="font-size: .8rem;">
                                        Belum tersedia di cabang mana pun.
                                    </div>
                                @endforelse
                            </div>

                           <div class="mfoot mt-3 d-flex justify-content-center">
                              <a href="https://wa.me/62895320322726?text={{ urlencode('Halo Admin, saya ingin memesan ' . $produk->nama_produk) }}"
                                 target="_blank"
                                 rel="noopener noreferrer"
                                 class="btn-red">
                                 <i class="fab fa-whatsapp"></i>
                                 Order via WhatsApp
                              </a>
                           </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12 text-center py-5">
                    <h5>Belum ada produk tersedia.</h5>
                    <p class="text-muted">
                        Produk yang ditambahkan admin akan muncul di sini.
                    </p>
                </div>
            @endforelse

        </div>

<div class="text-center mt-5">
    <a href="#menu" class="btn-red"
       onclick="document.querySelector('.filtbtn[data-f=all]').click()">
        <i class="fas fa-th-large"></i>
        Lihat Semua Menu
    </a>
</div>
    </div>
</section>
	  
      <!-- ============================================================
         FIX 4  MENU DETAIL POPUP MODAL
         ============================================================ -->
      <div id="menuPop">
         <div class="mpbox">
            <button class="mpclose" id="mpClose"><i class="fas fa-times"></i></button>
            <div class="mpimg"><img id="mpImg" src="" alt=""/></div>
            <div class="mpbody">
               <div id="mpCat"></div>
               <div id="mpTitle"></div>
               <div id="mpStars"></div>
               <div id="mpDesc"></div>
               <div id="mpPrice"></div>
               <div class="mpmeta" id="mpMeta"></div>
               <div class="mpqty">
                  <button class="mpqbtn" id="mpMinus">-</button>
                  <span class="mpqnum" id="mpQnum">1</span>
                  <button class="mpqbtn" id="mpPlus">+</button>
                  <span style="font-size:.82rem;color:#aaa;margin-left:9px;">portion</span>
               </div>
               <div class="mptags" id="mpTags"></div>
               <button class="mpaddcart" id="mpAddCart"><i class="fas fa-shopping-cart"></i>Add to Cart</button>
            </div>
         </div>
      </div>
	  
      <!-- ============================================================
         HISTORY  FIX 8 (alternating left/right text)
         ============================================================ -->
      <section id="history">
      <div class="container">
         <div class="text-center mb-5" data-aos="fade-up">
            <span class="slbl">Perjalanan Kami</span>
            <h2 class="stitle">Sejarah <span>Qonita Food Store</span></h2>
            <div class="sline"></div>
            <p class="sdesc mx-auto" style="max-width:480px;">Dari bekal rumahan hingga menjadi bagian dari keseharian warga Purwakarta - setiap langkah diracik dengan sepenuh hati.</p>
         </div>
         <div class="timeline" data-aos="fade-up">
            <!-- ITEM 1 (ODD - text on LEFT) -->
            <div class="tli">
               <div class="tl-left">
                  <div class="tlyear">Awal Mula</div>
                  <h5>Bekal Anak &amp; Peluang di Purwakarta</h5>
                  <p>Tidak sengaja iseng membuat bekal untuk anak. Setelah sempat jualan produk lain yang kurang laku, muncul gagasan melihat peluang pasar sekaligus menjadi pelopor pabrik dan distributor dimsum di Purwakarta.</p>
               </div>
               <div class="tl-center">
                  <div class="tldot"></div>
               </div>
               <div class="tl-right">
                  <div class="tlyear">Awal Mula</div>
                  <h5>Bekal Anak &amp; Peluang di Purwakarta</h5>
                  <p>Tidak sengaja iseng membuat bekal untuk anak. Setelah sempat jualan produk lain yang kurang laku, muncul gagasan melihat peluang pasar sekaligus menjadi pelopor pabrik dan distributor dimsum di Purwakarta.</p>
               </div>
            </div>

            <!-- ITEM 2 (EVEN - text on RIGHT) -->
            <div class="tli">
               <div class="tl-left">
                  <div class="tlyear">Mulai Jualan</div>
                  <h5>Dari Instagram hingga Tim Berkembang</h5>
                  <p>Awalnya berjualan lewat Instagram, lalu meluas ke sponsor dan talent. Bermula dari 1 karyawan, seiring meningkatnya pesanan tim terus bertambah hingga berkembang seperti sekarang.</p>
               </div>
               <div class="tl-center">
                  <div class="tldot"></div>
               </div>
               <div class="tl-right">
                  <div class="tlyear">Mulai Jualan</div>
                  <h5>Dari Instagram hingga Tim Berkembang</h5>
                  <p>Awalnya berjualan lewat Instagram, lalu meluas ke sponsor dan talent. Bermula dari 1 karyawan, seiring meningkatnya pesanan tim terus bertambah hingga berkembang seperti sekarang.</p>
               </div>
            </div>

            <!-- ITEM 3 (ODD - text on LEFT) -->
            <div class="tli">
               <div class="tl-left">
                  <div class="tlyear">Tips &amp; Trik</div>
                  <h5>Kelezatan Rasa &amp; Relasi Organisasi</h5>
                  <p>Penjualan terus tumbuh berkat kelezatan dalam setiap proses pembuatan serta memperluas relasi dengan berbagai organisasi, termasuk organisasi di kampus dan komunitas.</p>
               </div>
               <div class="tl-center">
                  <div class="tldot"></div>
               </div>
               <div class="tl-right">
                  <div class="tlyear">Tips &amp; Trik</div>
                  <h5>Kelezatan Rasa &amp; Relasi Organisasi</h5>
                  <p>Penjualan terus tumbuh berkat kelezatan dalam setiap proses pembuatan serta memperluas relasi dengan berbagai organisasi, termasuk organisasi di kampus dan komunitas.</p>
               </div>
            </div>
         </div>
      </div>
   </section>

<!-- LOKASI -->
<section id="lokasi" class="py-5" style="background-color: #FFF4E5;">
         <div class="container">
            
            <!-- Judul Section Mengikuti Gaya Template -->
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Lokasi & Outlet</span>
               <h2 class="stitle">Pusat produksi dan cabang resmi <span>Qonita Food Store</span></h2>
               <div class="sline"></div>
            </div>

            <div class="row">
               @foreach($cabangs as $cabang)
               <div class="col-md-6 mb-4">
                  <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
                        
                        <!-- TARUH DI SINI (UNTUK LANDING PAGE PELANGGAN) -->
                        @if(!empty($cabang->foto))
                           <img src="{{ asset('storage/' . $cabang->foto) }}" class="card-img-top" alt="{{ $cabang->nama_cabang }}" style="height: 220px; object-fit: cover;">
                        @else
                           <div style="height: 220px; background: #eee; display: flex; align-items: center; justify-content: center;" class="text-muted">
                              Tidak ada foto
                           </div>
                        @endif

                        <div class="card-body">
                           <!-- Keterangan Status: Pabrik atau Outlet -->
                                 <div class="mb-2">
                                    @if($cabang->id_cabang == 2) <!-- Sesuaikan angka ID pabrik di database kamu -->
                                       <span class="badge bg-warning text-dark" style="background-color: #886128 !important; color: white !important;">Pusat Produksi</span>
                                    @else
                                       <span class="badge bg-warning text-dark" style="background-color: #886128 !important; color: white !important;">Outlet Dimsum Qonita</span>
                                    @endif
                                 </div>
                           <h4 class="card-title fw-bold">{{ $cabang->nama_cabang }}</h4>
                           <p class="text-muted">📍 {{ $cabang->alamat }}</p>
                           
                           <!-- Embed Google Maps di bawahnya -->
                           <div style="height: 180px; border-radius: 10px; overflow: hidden;">
                              <iframe 
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    src="https://maps.google.com/maps?q={{ urlencode($cabang->alamat) }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
                              </iframe>
                           </div>
                        </div>
                  </div>
               </div>
            @endforeach
            </div>
         </div>
      </section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('#menu .filtbtn');
    const menuItems = document.querySelectorAll('#mgrid .mwrap');

    filterButtons.forEach(button => {

        button.addEventListener('click', function () {

            // Ambil kategori yang dipilih
            const selectedCategory = this.dataset.f;

            // Ubah tombol aktif
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            // Filter produk berdasarkan kategori
            menuItems.forEach(item => {

                const productCategory = item.dataset.c;

                if (
                    selectedCategory === 'all' ||
                    selectedCategory === productCategory
                ) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }

            });

        });

    });

});
</script>
@endsection