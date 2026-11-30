@extends('layouts.app')

@section('content')
    <!-- home start -->
    <section id="home">
        <video autoplay muted loop class="bg_vid">
            <source src="vid/vidhome.mp4" type="video/mp4">
        </video>
        <div class="container">
            <div class="info">
                <div class="content">
                    <h1>Selamat Datang di SMK BPPI</h1>
                    <p>Hijau Bersih Berkarakter</p>
                    <button  class="btn"><a href="#tentang">Selengkapnya</a></button>
                </div>
            </div>
        </div>
    </section>
    
    <!-- tentang start -->
    <section id="tentang">
        <div class="container hidden">
            <div class="content">
                <h1 style="text-align: center; font-size: 28px; font-weight: bold;">Tentang SMK BPPI Baleendah</h1>
                <p>SMK BPPI Baleendah didirikan pada tahun 2008 dengan komitmen menjadi sekolah kejuruan informatika yang siap menghadapi tantangan dunia kerja. 
                    Sekolah ini terus meningkatkan kualitas pendidikan dengan penyempurnaan sarana dan prasarana. 
                    Lulusan SMK BPPI Baleendah tidak hanya siap bekerja di bidang komputer, 
                    tetapi juga didorong untuk melanjutkan pendidikan ke perguruan tinggi atau berwirausaha.
                </p>
            </div>

            <div class="kotak">
                <div class="gerbang-container">
                <video class="foto-gerbang" autoplay muted loop playsinline>
                    <source src="vid/vidbawah.mp4" type="video/mp4">
                </video>
                <div class="feature">
                    <div class="feature-item">
                        <div class="icon-container"><i class="fa-solid fa-wifi"></i></div>
                        <div class="text-container">
                            <h3>Wifi di lingkungan sekolah</h3>
                            <p>Memberikan akses internet cepat untuk mendukung pembelajaran dan kegiatan lainnya</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="icon-container"><i class="fa-solid fa-fingerprint"></i></div>
                        <div class="text-container">
                            <h3>Absensi menggunakan Fingerprint</h3>
                            <p>Dengan sistem Fingerprint absensi, orang tua dapat memantau siswa nya dengan aplikasi jendela sekolah.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="icon-container"><i class="fa-solid fa-gift"></i></div>
                        <div class="text-container">
                            <h3>Proyektor di setiap kelas</h3>
                            <p>Proyektor dapat membantu memberikan pelayanan kegiatan pembelajaran dengan lebih baik dan menarik.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="visi-misi hidden">
                <div class="visi">
                    <div class="header"><h3 class="hover-title">Visi:</h3></div>
                    <p>Menciptakan lulusan yang berkompeten dengan kebutuhan industri serta berkarakter, religius, profesional dan berwawasan lingkungan YANG BERKOMPETEN DENGAN KEBUTUHAN INDUSTRI SERTA BERKARAKTER, RELIGIUS, PROFESIONAL, DAN BERWAWASAN LINGKUNGAN.</p>
                </div>
                <div class="misi">
                    <div class="header"><h3 class="hover-title">Misi:</h3></div>
                    <ul>
                        <li>Mewujudkan masyarakat sekolah yang relegius melalui peningkatan pendidikan yang memuat imtaq</li>
                        <li>Membangun prilaku disiplin Siswa sejak dini</li>
                        <li>Meningkatkan kemampuan siswa dalam kegiatan intra dan ekstrakurikuler</li>
                        <li>Meningkatkan efektifitas KBM serta pembinaan seluruh warga sekolah dalam menegakan disiplin yang dilandasi keikhlasan dan penuh rasa tanggungjawab</li>
                        <li>Mengembangkan dan memacu propesionalisme kerja, baik guru maupun tenaga tata laksana sehingga diperoleh sumber daya yang berkualitas</li>
                        <li>Menyiapkan lulusan dapat diserap oleh Dunia Industri, mampu berwirausaha dan dapat melanjutkan studi ke jenjang berikutnya</li>
                        <li>Mewujudkan lingkungan sekolah yang hijau, indah, aman dan Nyaman.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- mading -->
    <section id="mading">
        <div class="container">
            <div class="row">
                <!-- Kolom Kiri: Berita -->
                <div class="col-md-8 hidden">
                    <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Berita</h2>
                    <div class="divider-with-text"><span></span></div>
                    <div class="row">
                        @foreach ($news->take(4) as $berita)
                        <div class="col-md-6 mb-4 berita-mobile-hidden">
                            <div class="card shadow h-100 berita-item">
                                <a href="{{ route('news.show', $berita->id) }}" class="text-success text-decoration-none">
                                    <img src="{{ asset('storage/' . $berita->image) }}" class="card-img-top" alt="{{ $berita->title }}">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="{{ route('news.show', $berita->id) }}" class="t text-decoration-none">
                                            {{ Str::limit($berita->title, 80) }}
                                        </a>
                                    </h5>
                                    <small class="text-muted d-block mb-2">
                                        <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('d M Y') }}
                                    </small>
                                    <p class="card-text">{{ Str::limit(strip_tags($berita->content), 100) }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="text-center mt-3">
                            <a href="{{ route('news.index') }}" class="btn btn-outline-primary" id="btn-ot">Lihat Berita Lainnya</a>
                        </div>
                        <br>
                    </div>
                </div>

                <div class="col-md-4 hidden">
                    <div class="artikel-dan-staff-wrapper">
                        <!-- Artikel -->
                        <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Artikel</h2>
                        <div class="divider-with-text artikel-mobile-hidden"><span></span></div>
                        <div class="artikel-list">
                            @foreach ($articles->take(3) as $article)
                                <div class="card artikel-item">
                                    <div class="row g-0">
                                        <div class="col-4">
                                            <a href="{{ route('articles.show', $article->id) }}" class="text-dark text-decoration-none">
                                                <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded-start" alt="{{ $article->title }}">
                                            </a>
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body py-2 px-3">
                                                <h6 class="card-title mb-1">
                                                    <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none">
                                                        {{ Str::limit($article->title) }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fa fa-calendar"></i>
                                                    @if ($article->updated_at != $article->created_at)
                                                        Last edited: {{ \Carbon\Carbon::parse($article->updated_at)->translatedFormat('l, d F Y') }}
                                                    @else
                                                       Published: {{ \Carbon\Carbon::parse($article->created_at)->translatedFormat('l, d F Y') }}
                                                    @endif
                                                </small>
                                                <p class="card-text">{{ Str::limit(strip_tags($article->content), 20) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('articles.index') }}" class="btn btn-outline-primary" id="btn-ot">Lihat Artikel Lainnya</a>
                        </div>
                        <br>

                        <!-- Staff -->
                        <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Tim Sekolah</h2>
                        <div class="divider-with-text hidden"><span></span></div>
                        <div class="staff-container-2col">
                            @foreach($staffs->take(4) as $staff)
                                <div class="staff-card-large">
                                    <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->name }}" class="staff-image-large">
                                    <div class="staff-overlay-large">
                                        <p class="staff-name-large">{{ $staff->name }}</p>
                                        <p class="staff-position-large"><i class="fa-solid fa-briefcase" style="margin-right:5px;"></i>{{ $staff->position ?? $staff->department }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('tim_sekolah.index') }}" class="btn btn-outline-primary" id="btn-ot">Lihat Staf Lainnya</a>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan">
        <div class="container hidden">
            <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Program Keahlian</h2>
            <p class="description">Program Keahlian yang tersedia saat ini di SMK BPPI Baleendah</p>
            <div class="divider-with-text"><span></span></div>
            <div class="row">
                <!-- Sidebar Jurusan -->
                <div class="col-md-3">
                    <div class="jurusan-navigation">
                        @foreach ($jurusanList as $jurusan)
                            <button class="jurusan-tab" 
                                onclick="showJurusan('{{ $jurusan->id }}', '{{ $jurusan->nama_jurusan }}', '{{ Str::limit(strip_tags($jurusan->deskripsi),100) }}', '{{ asset('storage/' . $jurusan->logo_jurusan) }}', '{{ route('jurusan.show', $jurusan->id) }}')">
                                {{ $jurusan->nama_jurusan }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <!-- Konten Jurusan -->
                <div class="col-md-9">
                    <div class="jurusan-card d-flex align-items-center">
                        <div class="jurusan-text">
                            <h3 class="jurusan-name">Pilih Jurusan</h3>
                            <p class="jurusan-description">Klik salah satu jurusan untuk melihat informasi lengkap.</p>
                            <a href="#" id="more-button-link" style="display: none;">
                                <button class="btn btn-outline-primary" id="btn-ot">Lihat Selengkapnya</button>
                            </a>
                        </div>
                        <div class="jurusan-image">
                            <img src="{{ asset('img/logosmk.png') }}" id="jurusan-logo" class="jurusan-logo" alt="Jurusan Logo">
                        </div>
                    </div>
                </div>
            </div>
            @auth
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('jurusan.index') }}">
                    <button class="more-button admin-only">Lihat Semua Jurusan</button>
                </a>
            @endif
            @endauth
        </div>
    </section>

    <!-- ekskul start -->
    <section id="ekskul">
        <div class="container text-center hidden">
            <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Ekstrakurikuler</h2>
            <p>Macam-macam ekstrakurikuler yang ada di SMK BPPI Baleendah</p>
            <div class="divider-with-text"><span></span></div>
            <div class="row">
                @foreach ($ekskuls as $ekskul)
                <div class="col-md-4">
                    <div class="card ekskul-card text-center">
                        <div class="ekskul-image">
                            <a href="{{ url('/ekskul/' . $ekskul->id) }}" class="exkul-link">
                            <img src="{{ asset('storage/' . $ekskul->logo) }}" alt="{{ $ekskul->nama }}">
                        </div>
                        <h4 class="mt-3">
                            <strong>{{ $ekskul->nama }}</strong>
                            </a>
                        </h4>
                        <p>{{ Str::limit(strip_tags($ekskul->deskripsi), 100) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="{{ route('ekskul.index') }}" class="btn btn-outline-primary" id="btn-ot">Ekskul Lainnya</a>
            </div>
        </div>
    </section>

    <!-- gallery start -->
    <section id="gallery">
        <h2 style="text-align: center; font-size: 28px; font-weight: bold;">Gallery</h2>
        <p style="text-align: center;">Kumpulan foto-foto di SMK BPPI Baleendah</p>
        <div class="divider-with-text"><span></span></div>
        <div class="gallery-container hidden">
            @foreach($galleries->take(6) as $gallery)
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->name }}">
                    <div class="overlay">{{ $gallery->name }}</div>
                </div>
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 20px;">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-primary" style="border-radius:50%14px;">Kelola Gallery</a>
                @else
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary" style="border-radius:20px;">Selengkapnya</a>
                @endif
            @else
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary" style="border-radius:20px;">Selengkapnya</a>
            @endauth
        </div>
    </section>

    <!-- faq start -->
    <section id="faq">
     <div class="container hidden">
        <h2 class="faq-title">Frequently Asked Questions</h2>
        <p class="faq-subtitle">Pertanyaan yang sering ditanyakan</p>
        <div class="divider-with-text"><span></span></div>
        <div class="faq-container">
            @foreach ($faqs as $index => $faq)
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFAQ({{ $index }})">
                    <span class="faq-icon">❓</span> {{ $faq->question }}
                    <span class="toggle-icon" id="icon{{ $index }}">+</span>
                </button>
                <div class="faq-answer" id="answer{{ $index }}">
                    {{ $faq->description }}
                </div>
            </div>
            @endforeach
        </div>
        @auth
            @if (auth()->user()->role === 'admin')
                <div class="text-center mt-4">
                    <a href="{{ route('admin.faq.index') }}" class="btn btn-primary">Lainnya</a>
                </div>
            @endif
        @endauth
    </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="contact-container hidden">
            <h2>Kontak</h2>
            <div class="divider-with-text"><span></span></div>
            <div class="contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7920.179158852538!2d107.623453!3d-6.998732!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e688d37d39a17d1%3A0x336ee79e5df2ec1d!2sSMK%20BPPI%20Baleendah!5e0!3m2!1sid!2sid!4v1739975396655!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p>Kontak yang dapat dihubungi</p>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><strong>Lokasi:</strong><br>Jl. Adipati Agung No.23, Baleendah, Kec. Baleendah, Kabupaten Bandung, Jawa Barat 40375.</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <p><strong>Email:</strong><br>smk@bppi.sch.id | smkbppi2008@gmail.com.</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <p><strong>Telepon:</strong><br>022-5943350 | HP: 0857-2304-5600.</p>
                </div>
            </div>
            <div class="social-media">
                <a href="https://www.instagram.com/smkbppi_be?igsh=MW5jdTZ4ajcwZ3A4cQ==" target="_blank" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@smkbppibaleendah?_r=1&_t=ZS-93FjFTnnv4H" target="_blank" class="social-icon tiktok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Script IntersectionObserver (Animasi Scroll)
    document.addEventListener("DOMContentLoaded", function () {
        const hiddenElements = document.querySelectorAll(".hidden");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                } else {
                    entry.target.classList.remove("show");
                }
            });
        }, { threshold: 0.2 });
        hiddenElements.forEach(el => observer.observe(el));
    });

    // Script Animasi Show Jurusan
    function showJurusan(id, nama, deskripsi, logo, link) {
        const card = document.querySelector('.jurusan-card');
        const name = document.querySelector('.jurusan-name');
        const desc = document.querySelector('.jurusan-description');
        const logoImg = document.getElementById('jurusan-logo');
        const moreBtn = document.getElementById('more-button-link');

        card.classList.add('fade-out');

        setTimeout(() => {
            name.textContent = nama;
            desc.textContent = deskripsi;
            logoImg.src = logo;
            moreBtn.href = link;
            moreBtn.style.display = 'inline-block';

            card.classList.remove('fade-out');
            card.classList.add('fade-in');

            setTimeout(() => {
                card.classList.remove('fade-in');
            }, 500);
        }, 300);
    }

    // Script Toggle FAQ
    function toggleFAQ(index) {
        const answer = document.getElementById("answer" + index);
        const icon = document.getElementById("icon" + index);

        if (answer.classList.contains("active")) {
            answer.classList.remove("active");
            icon.textContent = "+";
        } else {
            answer.classList.add("active");
            icon.textContent = "-";
        }
    }
</script>
@endpush