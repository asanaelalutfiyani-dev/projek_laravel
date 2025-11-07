<body>
    @include('layouts.header')

    <div class="container">
        <h2 class="judul">Data Diri</h2>
        <div class="grid-data">
            <div class="item"><span class="label">Nama:</span> Asa Naela Lutfiyani</div>
            <div class="item"><span class="label">NIM:</span> 2023150058</div>
            <div class="item"><span class="label">Kelas:</span> TI-2</div>
            <div class="item"><span class="label">Progdi:</span> Teknik Informatika</div>
            <div class="item"><span class="label">Fakultas:</span> Teknik dan Ilmu Komputer</div>
            <div class="item"><span class="label">Alamat:</span> Jl. Merdeka No. 45, Jakarta</div>
        </div>
    </div>

    @include('layouts.footer')
</body>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f7f9fc;
        color: #333;
    }

    .container {
        width: 60%;
        margin: 30px auto;
        text-align: center;
    }

    .container h2 {
        color: #222;
        margin-bottom: 20px;
        font-size: 28px;
    }

    .grid-data {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .item {
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        text-align: left;
    }

    .label {
        font-weight: bold;
        color: #0066cc;
    }
</style>    