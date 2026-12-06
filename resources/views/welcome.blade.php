<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pondok Pesantren Riyadhul Aliyyah</title>
    <meta name="description" content="Website resmi Pondok Pesantren Riyadhul Aliyyah">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" id="top">
        <div class="header-inner">
            <a class="brand" href="#top" aria-label="Beranda Pondok Pesantren Riyadhul Aliyyah">
                <img class="brand-mark" src="{{ asset('images/riyadhul-aliyyah-logo.png') }}" alt="Logo Pondok Pesantren Riyadhul Aliyyah">
                <span class="brand-copy">
                    <strong>RIYADHUL ALIYYAH</strong>
                    <small>PONDOK PESANTREN</small>
                </span>
            </a>

            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a class="active" href="#top">Beranda</a>
                <a href="#tentang">Profil</a>
                <a href="#peserta-didik">Peserta Didik</a>
                <a href="#lokasi">Lokasi</a>
                <a href="/pendaftaran">Pendaftaran</a>
                <a href="#layanan">Pendidikan</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <div class="header-actions">
                <button class="icon-button" id="searchButton" type="button" aria-label="Cari">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4 4"></path></svg>
                </button>
                <button class="menu-button" id="menuButton" type="button" aria-expanded="false" aria-label="Buka menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="search-overlay" id="searchOverlay" aria-hidden="true">
        <button class="search-close" id="searchClose" type="button" aria-label="Tutup pencarian">&times;</button>
        <form class="search-box">
            <input type="search" placeholder="Cari berita atau informasi..." aria-label="Pencarian">
            <button type="submit">Cari</button>
        </form>
    </div>

    <nav class="mobile-nav" id="mobileNav" aria-label="Navigasi mobile">
        <a href="#top">Beranda</a>
        <a href="#tentang">Profil</a>
        <a href="#peserta-didik">Peserta Didik</a>
        <a href="#lokasi">Lokasi</a>
        <a href="/pendaftaran">Pendaftaran</a>
        <a href="#layanan">Pendidikan</a>
        <a href="#kontak">Kontak</a>
    </nav>

    <main>
        <section class="hero" aria-label="Berita utama">
            <div class="hero-slide">
                <img src="{{ asset('images/hero-cisempur-new.png') }}" alt="Suasana Pondok Pesantren Riyadhul Aliyyah Cisempur">
            </div>
            <div class="hero-shade"></div>
            <div class="hero-content">
                <div class="hero-copy">
                    <span class="eyebrow">Cisempur · Caringin · Bogor</span>
                    <h1>Pondok Pesantren <span class="hero-title-word hero-title-riyadhul">Riyadhul</span> <span class="hero-title-word hero-title-aliyyah">Aliyyah</span></h1>
                    <p>Lingkungan pendidikan Islam yang menumbuhkan ilmu, akhlak, dan pengabdian kepada masyarakat.</p>
                    <div class="hero-meta">
                        <span>Pendidikan dan pembinaan santri</span>
                        <a href="#tentang">Kenali Pesantren <span>→</span></a>
                    </div>
                </div>
                <button class="video-button" type="button" id="videoButton" aria-label="Tonton video Riyadhul Aliyyah">
                    <span class="play"><svg viewBox="0 0 24 24"><path d="m9 7 8 5-8 5Z"></path></svg></span>
                    <span><small>Tonton</small>Suasana Pesantren</span>
                </button>
            </div>
        </section>

        <section class="quick-services" id="layanan" aria-label="Fokus pendidikan pesantren">
            <a class="quick-card" href="#mitra">
                <span class="quick-icon">
                    <svg viewBox="0 0 24 24"><path d="M7 3h10v18H7zM9.5 7h5M9.5 11h5M9.5 15h3"></path></svg>
                </span>
                <span class="quick-copy"><small>Pendidikan</small><strong>Kitab Kuning</strong><em>Menguatkan pemahaman khazanah keilmuan Islam.</em></span>
                <span class="quick-arrow">→</span>
            </a>
            <a class="quick-card" href="#mitra">
                <span class="quick-icon">
                    <svg viewBox="0 0 24 24"><path d="M4 5h16v14H4zM8 9h8M8 13h5"></path></svg>
                </span>
                <span class="quick-copy"><small>Pendidikan</small><strong>Bahasa Arab</strong><em>Mendalami bahasa sebagai kunci memahami sumber ilmu.</em></span>
                <span class="quick-arrow">→</span>
            </a>
            <a class="quick-card" href="#mitra">
                <span class="quick-icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="m14.5 9.5-2 5-3 1 2-5Z"></path></svg>
                </span>
                <span class="quick-copy"><small>Pendidikan</small><strong>Fikih dan Tasawuf</strong><em>Membentuk pemahaman agama dan kedalaman spiritual.</em></span>
                <span class="quick-arrow">→</span>
            </a>
            <a class="quick-card" href="#mitra">
                <span class="quick-icon">
                    <svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M9 17h6M9 7h6M9 11h6"></path></svg>
                </span>
                <span class="quick-copy"><small>Pembinaan</small><strong>Akhlak dan Khidmah</strong><em>Menanamkan adab serta kepedulian kepada sesama.</em></span>
                <span class="quick-arrow">→</span>
            </a>
        </section>

        <section class="about-section" id="tentang">
            <div class="section-heading">
                <span class="section-kicker">Tentang Kami</span>
                <h2>Mendidik Generasi Berilmu<br>dan Berakhlak Mulia</h2>
            </div>
            <div class="about-grid">
                <div class="about-copy">
                    <p>Pondok Pesantren Riyadhul Aliyyah berada di Cisempur, Caringin, Kabupaten Bogor. Pesantren berfokus pada pendidikan agama, pengkajian kitab, pembinaan akhlak, dan pengabdian kepada masyarakat dalam suasana kehidupan pesantren.</p>
                    <div class="about-actions">
                        <a class="button-primary" href="#kontak">Hubungi Kami <span>→</span></a>
                        <a class="button-secondary" href="/sejarah">Sejarah Pondok <span>→</span></a>
                    </div>
                </div>
                <div class="about-gallery">
                    <figure class="gallery-main"><img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=900&q=85" alt="Ilustrasi lingkungan pendidikan pesantren"></figure>
                    <figure><img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=700&q=85" alt="Ilustrasi kegiatan belajar"></figure>
                    <figure><img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=700&q=85" alt="Ilustrasi kebersamaan para santri"></figure>
                </div>
            </div>
        </section>

        <section class="locations-section" id="lokasi">
            <div class="section-heading">
                <div>
                    <span class="section-kicker">Lokasi Kami</span>
                    <h2>Cisempur, Caringin</h2>
                </div>
                <p>Pondok Pesantren Riyadhul Aliyyah, Kabupaten Bogor, Jawa Barat.</p>
            </div>
            <div class="locations-grid single">
                <a class="location-card cisempur" href="/sejarah">
                    <span class="location-number">01 / BOGOR</span>
                    <span class="location-card-content">
                        <small>Cisempur · Caringin</small>
                        <strong>Riyadhul Aliyyah Cisempur</strong>
                        <em>Kabupaten Bogor, Jawa Barat · Pusat pendidikan dan pembinaan santri.</em>
                        <b>Lihat profil pesantren <span>→</span></b>
                    </span>
                </a>
            </div>
            <a class="admission-cta" href="/pendaftaran">
                <span><small>Pendaftaran Santri Baru</small><strong>Mulai pendaftaran untuk lokasi Cisempur</strong></span>
                <b>Isi formulir <span>→</span></b>
            </a>
        </section>

        <section class="students-section" id="peserta-didik">
            <div class="students-image">
                <img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=1000&q=85" alt="Ilustrasi peserta didik belajar dan beraktivitas bersama">
                <span class="students-image-label">Tumbuh bersama dalam ilmu dan adab</span>
            </div>
            <div class="students-copy">
                <span class="section-kicker">Peserta Didik</span>
                <h2>Mendampingi Santri untuk Tumbuh dan Berdaya</h2>
                <p>Setiap santri didampingi untuk mengembangkan pemahaman agama, membiasakan akhlak mulia, serta membangun kemandirian dan kepedulian terhadap sesama.</p>
                <div class="student-count">
                    <strong data-count="14">0</strong>
                    <span><b>santri perintis</b><small>pada masa awal pesantren · data historis</small></span>
                </div>
                <div class="student-pillars">
                    <div><span>01</span><strong>Belajar</strong><small>Memperdalam ilmu agama dan tradisi keilmuan pesantren.</small></div>
                    <div><span>02</span><strong>Berakhlak</strong><small>Membiasakan adab, tanggung jawab, dan sikap saling menghormati.</small></div>
                    <div><span>03</span><strong>Berdaya</strong><small>Melatih kemandirian dan semangat berkhidmah di masyarakat.</small></div>
                </div>
                <a class="button-primary" href="#layanan">Lihat Fokus Pendidikan <span>→</span></a>
            </div>
        </section>

        <section class="stats" aria-label="Nilai pendidikan pesantren">
            <div class="stat"><span class="stat-icon">01</span><div><strong>Ilmu</strong><small>Belajar dengan tekun</small></div></div>
            <div class="stat"><span class="stat-icon">02</span><div><strong>Adab</strong><small>Mengutamakan akhlak</small></div></div>
            <div class="stat"><span class="stat-icon">03</span><div><strong>Amal</strong><small>Menghidupkan ilmu</small></div></div>
            <div class="stat"><span class="stat-icon">04</span><div><strong>Khidmah</strong><small>Mengabdi kepada sesama</small></div></div>
        </section>

        <section class="partners" id="mitra">
            <div class="partner-intro">
                <span class="section-kicker">Nilai Pesantren</span>
                <h2>Belajar dengan Ilmu,<br><em>Hidup dengan Adab</em></h2>
                <p>Pendidikan pesantren memadukan penguatan ilmu agama dengan pembiasaan akhlak dan kepedulian sosial.</p>
                <a class="button-primary" href="/sejarah">Kenali Perjalanan Kami <span>→</span></a>
            </div>
            <div class="partner-grid" aria-label="Nilai pendidikan">
                <div class="partner-logo"><strong>Dakwah di masyarakat</strong></div>
                <div class="partner-logo"><strong>Bahasa Arab</strong></div>
                <div class="partner-logo"><strong>Kitab kuning</strong></div>
                <div class="partner-logo"><strong>Ilmu fikih</strong></div>
                <div class="partner-logo"><strong>Nahwu dan saraf</strong></div>
                <div class="partner-logo"><strong>Tasawuf</strong></div>
                <div class="partner-logo"><strong>Qadiriyah</strong></div>
                <div class="partner-logo"><strong>Naqsyabandiyah</strong></div>
            </div>
        </section>

        <section class="news-section" id="berita">
            <div class="section-heading">
                <span class="section-kicker">Pembelajaran</span>
                <h2>Ruang Tumbuh Para Santri</h2>
            </div>
            <div class="news-grid">
                <article class="news-card featured" data-search="ilmu agama bahasa arab kitab kuning fikih tasawuf">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=85" alt="Ilustrasi kegiatan pembelajaran">
                    <div><span>Tradisi Keilmuan</span><h3>Mengkaji khazanah ilmu Islam</h3><small>Bahasa Arab, kitab kuning, fikih, dan tasawuf</small></div>
                </article>
                <article class="news-card" data-search="pembinaan diri adab akhlak disiplin tanggung jawab">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=85" alt="Ilustrasi kegiatan belajar bersama">
                    <div><span>Pembinaan Diri</span><h3>Mengembangkan adab dan akhlak</h3><small>Menumbuhkan disiplin, tanggung jawab, dan sikap hormat</small></div>
                </article>
                <article class="news-card" data-search="kehidupan pesantren kebersamaan khidmah masyarakat">
                    <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&w=700&q=85" alt="Ilustrasi kebersamaan di lingkungan pendidikan">
                    <div><span>Kehidupan Pesantren</span><h3>Belajar hidup bersama dan berkhidmah</h3><small>Membangun kebersamaan dan kepedulian kepada masyarakat</small></div>
                </article>
            </div>
        </section>
    </main>

    <footer id="kontak">
        <div class="footer-main">
            <div class="footer-brand">
                <img class="brand-mark" src="{{ asset('images/riyadhul-aliyyah-logo.png') }}" alt="Logo Pondok Pesantren Riyadhul Aliyyah">
                <div><strong>PONDOK PESANTREN RIYADHUL ALIYYAH</strong><small>Mendidik Generasi Berakhlak</small></div>
            </div>
            <p>Pondok pesantren yang membina santri melalui pendidikan agama, akademik, dan pembentukan akhlak mulia.</p>
            <div class="footer-contact">
                <strong>Hubungi Kami</strong>
                <span>Pondok Pesantren Riyadhul Aliyyah</span>
                <span>Cisempur, Caringin, Kabupaten Bogor, Jawa Barat</span>
                <strong class="social-heading">Ikuti Kami</strong>
                <div class="social-links" aria-label="Media sosial Riyadhul Aliyyah">
                    <a href="https://www.instagram.com/pp.riyadhulaliyyah/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Riyadhul Aliyyah">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="social-fill" cx="18" cy="6" r="1"></circle></svg>
                    </a>
                    <a href="https://www.youtube.com/@PPRIYADHULALIYYAH" target="_blank" rel="noopener noreferrer" aria-label="YouTube Riyadhul Aliyyah">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path class="social-fill" d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8Z"></path><path class="social-cutout" d="m9.7 15.4 6.1-3.4-6.1-3.4z"></path></svg>
                    </a>
                    <a href="https://www.tiktok.com/@ppriyadhulaliyyah" target="_blank" rel="noopener noreferrer" aria-label="TikTok Riyadhul Aliyyah">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path class="social-fill" d="M19.6 7.1a6.8 6.8 0 0 1-4.2-1.4v8.1a6.1 6.1 0 1 1-5.3-6.1v3.2a3 3 0 1 0 2.1 2.9V2.5h3.2a6.8 6.8 0 0 0 4.2 4.6z"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom"><span>&copy; 2026 Pondok Pesantren Riyadhul Aliyyah</span><a href="#top">Kembali ke atas ↑</a></div>
    </footer>

    <div class="video-modal" id="videoModal" aria-hidden="true">
        <button type="button" id="videoClose" aria-label="Tutup video">&times;</button>
        <video class="profile-video" id="profileVideo" controls playsinline preload="metadata">
            <source src="{{ asset('videos/riyadhul-aliyyah-cisempur.mp4') }}" type="video/mp4">
            Browser Anda tidak mendukung pemutaran video.
        </video>
    </div>
</body>
</html>
