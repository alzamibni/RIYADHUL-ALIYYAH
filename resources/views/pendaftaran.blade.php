<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Santri Baru - Riyadhul Aliyyah</title>
    <meta name="description" content="Formulir pendaftaran santri baru Riyadhul Aliyyah Cisempur">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header history-header">
        <div class="header-inner">
            <a class="brand" href="/" aria-label="Kembali ke beranda Riyadhul Aliyyah">
                <img class="brand-mark" src="{{ asset('images/riyadhul-aliyyah-logo.png') }}" alt="Logo Pondok Pesantren Riyadhul Aliyyah">
                <span class="brand-copy">
                    <strong>PONDOK PESANTREN</strong>
                    <small>RIYADHUL ALIYYAH</small>
                </span>
            </a>
            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a href="/">Beranda</a>
                <a class="active" href="/pendaftaran">Pendaftaran</a>
                <a href="/sejarah">Sejarah Cisempur</a>
                <a href="/#kontak">Kontak</a>
            </nav>
            <div class="header-actions">
                <a class="icon-button history-home" href="/" aria-label="Kembali ke beranda">⌂</a>
                <button class="menu-button" id="menuButton" type="button" aria-expanded="false" aria-label="Buka menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <nav class="mobile-nav" id="mobileNav" aria-label="Navigasi mobile">
        <a href="/">Beranda</a>
        <a href="/pendaftaran">Pendaftaran</a>
        <a href="/sejarah">Sejarah Cisempur</a>
        <a href="/#kontak">Kontak</a>
    </nav>

    <main>
        <section class="history-hero registration-hero">
            <div class="history-hero-overlay"></div>
            <div class="history-hero-content">
                <span class="eyebrow">Cisempur · Caringin · Bogor</span>
                <h1>Pendaftaran Santri Baru</h1>
                <p>Isi formulir awal pendaftaran. Pastikan data calon santri dan wali diisi dengan benar.</p>
            </div>
        </section>

        <section class="registration-layout">
            <div class="registration-info">
                <span class="section-kicker">Informasi Pendaftaran</span>
                <h2>Mulai Langkah Menuntut Ilmu</h2>
                <p>Formulir ini adalah pengajuan pendaftaran awal untuk lokasi Riyadhul Aliyyah Cisempur. Pengiriman formulir belum berarti calon santri telah diterima.</p>
                <div class="registration-note">
                    <strong>Sebelum mengirim</strong>
                    <p>Periksa kembali nama, tanggal lahir, dan nomor telepon wali. Data digunakan oleh pihak pesantren untuk menindaklanjuti pengajuan pendaftaran.</p>
                </div>
                <a class="text-link" href="/sejarah">Pelajari sejarah Pondok Pesantren <span>→</span></a>
            </div>

            <form class="registration-form" method="POST" action="{{ route('pendaftaran.store') }}">
                @csrf

                @if (session('status'))
                    <div class="form-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="form-error-summary" role="alert">
                        Ada data yang perlu diperiksa. Silakan perbaiki bagian yang ditandai.
                    </div>
                @endif

                <div class="form-heading">
                    <span class="section-kicker">Formulir Calon Santri</span>
                    <h2>Data Pendaftaran</h2>
                </div>

                <label class="form-field">
                    <span>Nama lengkap calon santri <b>*</b></span>
                    <input type="text" name="student_name" value="{{ old('student_name') }}" maxlength="120" autocomplete="name" required>
                    @error('student_name')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <div class="form-row">
                    <label class="form-field">
                        <span>Tanggal lahir <b>*</b></span>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" max="{{ now()->toDateString() }}" required>
                        @error('birth_date')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="form-field">
                        <span>Jenis kelamin <b>*</b></span>
                        <select name="gender" required>
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                        </select>
                        @error('gender')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                </div>

                <label class="form-field">
                    <span>Nama orang tua / wali <b>*</b></span>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" maxlength="120" autocomplete="name" required>
                    @error('guardian_name')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <label class="form-field">
                    <span>Nomor telepon orang tua / wali <b>*</b></span>
                    <input type="tel" name="guardian_phone" value="{{ old('guardian_phone') }}" inputmode="numeric" pattern="[0-9]{10,15}" minlength="10" maxlength="15" autocomplete="tel" placeholder="10–15 digit, contoh: 081234567890" aria-describedby="guardian-phone-help" required>
                    <small id="guardian-phone-help">Masukkan angka saja, 10 sampai 15 digit.</small>
                    @error('guardian_phone')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <label class="form-field">
                    <span>Asal sekolah terakhir <b>*</b></span>
                    <input type="text" name="previous_school" value="{{ old('previous_school') }}" maxlength="160" required>
                    @error('previous_school')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <label class="form-field">
                    <span>Alamat lengkap <b>*</b></span>
                    <textarea name="address" rows="3" maxlength="1000" autocomplete="street-address" required>{{ old('address') }}</textarea>
                    @error('address')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <label class="form-field">
                    <span>Catatan tambahan <small>(opsional)</small></span>
                    <textarea name="notes" rows="3" maxlength="1000">{{ old('notes') }}</textarea>
                    @error('notes')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <label class="consent-field">
                    <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent')) required>
                    <span>Saya menyatakan data yang diisi benar dan menyetujui penggunaannya untuk keperluan proses pendaftaran. <b>*</b></span>
                </label>
                @error('privacy_consent')<small class="field-error">{{ $message }}</small>@enderror

                <button class="button-primary form-submit" type="submit">Kirim Pendaftaran <span>→</span></button>
                <p class="form-privacy">Data pendaftaran disimpan di sistem website untuk ditindaklanjuti oleh pengelola.</p>
            </form>
        </section>
    </main>

    <footer>
        <div class="footer-main">
            <div class="footer-brand">
                <img class="brand-mark" src="{{ asset('images/riyadhul-aliyyah-logo.png') }}" alt="Logo Pondok Pesantren Riyadhul Aliyyah">
                <div><strong>PONDOK PESANTREN RIYADHUL ALIYYAH</strong><small>Cisempur · Caringin · Bogor</small></div>
            </div>
            <p>Formulir pendaftaran awal santri baru untuk lokasi Cisempur, Caringin, Kabupaten Bogor.</p>
            <div class="footer-contact">
                <strong>Navigasi</strong>
                <a href="/">Beranda</a>
                <a href="/sejarah">Sejarah Cisempur</a>
                <strong class="social-heading">Ikuti Kami</strong>
                <div class="social-links" aria-label="Media sosial Riyadhul Aliyyah">
                    <a href="https://www.instagram.com/pp.riyadhulaliyyah/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Riyadhul Aliyyah"><span>IG</span></a>
                    <a href="https://www.youtube.com/@PPRIYADHULALIYYAH" target="_blank" rel="noopener noreferrer" aria-label="YouTube Riyadhul Aliyyah"><span>YT</span></a>
                    <a href="https://www.tiktok.com/@ppriyadhulaliyyah" target="_blank" rel="noopener noreferrer" aria-label="TikTok Riyadhul Aliyyah"><span>TT</span></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom"><span>&copy; 2026 Pondok Pesantren Riyadhul Aliyyah</span><a href="/">Kembali ke beranda ↑</a></div>
    </footer>
</body>
</html>
