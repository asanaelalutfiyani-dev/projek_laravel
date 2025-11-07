<body>
    @include('layouts.header')
    <div class = "container mt-5 mb-5">
        <h2>Form Kontak</h2>
        <form action = "{{ route('kontak.kirim') }}" method = "POST">
            @csrf
            <div class = "mb-6">
                <label for = "nama" class = "form-label">Nama Lengkap</label>
                <input type = "text" class = "form-control" id = "nama" name = "nama" required>
            </div>
            <div class = "mb-6">
                <label for = "email" class = "form-label">Email</label>
                <input type = "email" class = "form-control" id = "email" name = "email" required>
            </div>
            <div class = "mb-6">
                <label for = "no_hp" class = "form-label">Nomor Handphone</label>
                <input type = "text" class = "form-control" id = "no_hp" name = "no_hp" required>
            </div>
            <div class = "mb-6">
                <label for = "pesan" class = "form-label">Pesan</label>
                <textarea class = "form-control" id = "pesan" name = "pesan" rows = "4" required></textarea>
            </div>
            <button type = "submit" class = "btn btn-primary">Kirim</button>
        </form>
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
        width: 80%;
        margin: 30px auto;
        text-align: center;
    }

    .container h2 {
        color: #222;
        margin-bottom: 20px;
        font-size: 28px;
    }

    .kontak-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .info-kontak, .form-kontak {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        text-align: left;
    }

    .info-kontak h3, .form-kontak h3 {
        margin-top: 0;
        color: #0066cc;
        font-size: 22px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .form-group input, .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
    }

    .btn-kirim {
        background-color: #0066cc;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
    }

    .btn-kirim:hover {
        background-color: #005bb5;
    }
</style>