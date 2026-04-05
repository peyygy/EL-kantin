<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KantinKu</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, #ffffff 0%, transparent 36%), linear-gradient(145deg, #f1f1f1 0%, #d6d6d6 54%, #f5f5f5 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(145deg, #0f0f0f 0%, #2b2b2b 54%, #4c4c4c 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.2);
        }

        .navbar h1 {
            font-size: 24px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .logout-inline-form {
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 18px 32px rgba(0, 0, 0, 0.09);
            margin-bottom: 30px;
            border: 1px solid #d3d3d3;
        }

        .welcome h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #4d4d4d;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s;
            border: 1px solid #d7d7d7;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .card p {
            color: #505050;
            font-size: 14px;
        }

        .user-info {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.08);
            border: 1px solid #d7d7d7;
        }

        .user-info h3 {
            color: #333;
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dddddd;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #555;
            font-weight: 600;
        }

        .info-value {
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #232323;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>ðŸ½ï¸ KantinKu</h1>
        <div class="navbar-right">
            <div class="navbar-user">
                <span>{{ Auth::user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="logout-inline-form">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Selamat datang, {{ Auth::user()->name }}! ðŸ‘‹</h2>
            <p>Anda telah berhasil login ke sistem KantinKu. Gunakan menu di bawah untuk mengakses fitur-fitur yang tersedia.</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">ðŸ›’</div>
                <h3>Pesan Menu</h3>
                <p>Lihat dan pesan menu makanan yang tersedia di kantin sekolah</p>
            </div>

            <div class="card">
                <div class="card-icon">ðŸ“‹</div>
                <h3>Pesanan Saya</h3>
                <p>Lihat daftar pesanan yang telah Anda buat</p>
            </div>

            <div class="card">
                <div class="card-icon">ðŸ’³</div>
                <h3>Saldo</h3>
                <p>Cek saldo dompet digital Anda di aplikasi</p>
            </div>

            <div class="card">
                <div class="card-icon">ðŸ””</div>
                <h3>Notifikasi</h3>
                <p>Terima notifikasi tentang pesanan dan promosi</p>
            </div>
        </div>

        <div class="user-info">
            <h3>Informasi Profil</h3>
            <div class="info-item">
                <span class="info-label">Nama:</span>
                <span class="info-value">{{ Auth::user()->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ Auth::user()->email }}</span>
            </div>
            @if(Auth::user()->role?->name === 'siswa')
            <div class="info-item">
                <span class="info-label">NISN:</span>
                <span class="info-value">{{ Auth::user()->nisn ?? '-' }}</span>
            </div>
            @endif

            @if(Auth::user()->role?->name === 'admin_kantin')
            <div class="info-item">
                <span class="info-label">Kantin:</span>
                <span class="info-value">{{ Auth::user()->canteen?->name ?? '-' }}</span>
            </div>
            @endif
            <div class="info-item">
                <span class="info-label">Status:</span>
                <span class="info-value">
                    <span class="status-badge">{{ ucfirst(Auth::user()->status ?? 'active') }}</span>
                </span>
            </div>
        </div>
    </div>
</body>
</html>


