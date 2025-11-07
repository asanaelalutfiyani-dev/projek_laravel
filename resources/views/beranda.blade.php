<body>
    @include('layouts.header')

    <div class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di Website Saya</h1>
            <p>Halo, saya <strong>Asa Naela</strong>. Website ini berisi tentang profil, aktivitas, dan kontak saya.</p>
            <a href="{{ url('/datadiri') }}" class="btn-utama">Lihat Data Diri</a>
        </div>
    </div>

    <div class="container">
        <h2 class="judul">Tentang Saya</h2>
        <p class="deskripsi">
            Saya adalah mahasiswa Teknik Informatika yang tertarik pada pengembangan web,
            pemrograman, dan teknologi terbaru. Website ini dibuat untuk berbagi informasi mengenai diri saya,
            aktivitas yang saya lakukan, dan cara menghubungi saya.
        </p>

        <h2 class="judul">Aktivitas</h2>
        <div class="grid-aktivitas">
            <div class="card">
                <h3>Kuliah</h3>
                <p>Mendalami teori dan praktik pemrograman, basis data, serta pengembangan aplikasi.</p>
            </div>
            <div class="card">
                <h3>Proyek</h3>
                <p>Mengerjakan beberapa proyek web menggunakan Laravel, PHP, dan JavaScript.</p>
            </div>
            <div class="card">
                <h3>Hobi</h3>
                <p>Membaca buku teknologi, menulis catatan coding, dan bermain game strategi.</p>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f5f7fa;
        color: #333;
    }

    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #3c356f, #24005d);
        color: white;
        text-align: center;
        padding: 80px 20px;
    }

    .hero-content h1 {
        font-size: 36px;
        margin-bottom: 15px;
    }

    .hero-content p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .btn-utama {
        background: #3c22e6;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-utama:hover {
        background: #ca6515;
    }

    /* Container umum */
    .container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    /* Judul */
    .judul {
        text-align: center;
        margin: 25px 0;
        font-size: 26px;
        font-weight: bold;
        color: #2c3e50;
    }

    /* Deskripsi */
    .deskripsi {
        text-align: center;
        font-size: 16px;
        color: #555;
        margin-bottom: 30px;
    }

    /* Grid aktivitas */
    .grid-aktivitas {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .card {
        background: #ecf0f1;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        transition: 0.3s;
    }

    .card h3 {
        margin-bottom: 10px;
        color: #34495e;
    }

    .card:hover {
        background: #d0d7de;
        transform: translateY(-5px);
    }

</style>