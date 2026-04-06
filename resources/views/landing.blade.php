@extends('layouts.app')

@section('title', 'Sewa Motor - Platform Rental Motor')

@section('content')
<style>
    .landing-hero {
        margin-top: 1rem;
        border-radius: 24px;
        padding: 2rem;
        border: 1px solid #dbe8ec;
        background:
            radial-gradient(600px 260px at 92% 12%, rgba(0, 109, 119, 0.24), transparent 65%),
            radial-gradient(460px 220px at 8% 92%, rgba(255, 138, 61, 0.2), transparent 70%),
            linear-gradient(135deg, #ffffff, #f3fafb 44%, #fff5ec);
        box-shadow: 0 16px 36px rgba(13, 64, 79, 0.14);
    }

    .landing-hero-grid {
        display: grid;
        grid-template-columns: 1.25fr .75fr;
        gap: 1.4rem;
        align-items: stretch;
    }

    .landing-kicker {
        font-size: .76rem;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: #0d6b74;
        font-weight: 800;
    }

    .landing-title {
        font-family: 'Sora', sans-serif;
        font-size: clamp(1.9rem, 4.2vw, 3rem);
        line-height: 1.15;
        margin: .5rem 0 .7rem;
        color: #12252f;
    }

    .landing-subtitle {
        font-size: 1rem;
        color: #4d6571;
        max-width: 60ch;
    }

    .landing-actions {
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
        margin-top: 1.1rem;
    }

    .landing-side {
        background: rgba(255, 255, 255, .86);
        border: 1px solid #dce9ee;
        border-radius: 18px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: .85rem;
    }

    .landing-side h3 {
        margin: 0;
        font-family: 'Sora', sans-serif;
        font-size: 1rem;
    }

    .landing-feature {
        border: 1px dashed #d2e3e8;
        border-radius: 12px;
        padding: .62rem .68rem;
        background: #fbfefe;
        color: #49616f;
        font-size: .9rem;
    }

    .landing-stats {
        margin-top: 1rem;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .7rem;
    }

    .landing-stat {
        border-radius: 14px;
        padding: .85rem .9rem;
        border: 1px solid #dfe9ed;
        background: #ffffff;
    }

    .landing-stat .num {
        font-size: 1.35rem;
        font-weight: 800;
        color: #112a36;
    }

    .landing-stat .txt {
        font-size: .83rem;
        color: #56707d;
    }

    .landing-grid3 {
        margin-top: 1rem;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .9rem;
    }

    .landing-role {
        border-radius: 16px;
        border: 1px solid #dfe9ed;
        background: #fff;
        box-shadow: 0 10px 26px rgba(20, 66, 82, 0.09);
        padding: 1rem;
    }

    .landing-role h3 {
        margin: 0;
        font-family: 'Sora', sans-serif;
        font-size: 1.05rem;
    }

    .landing-role p {
        margin-top: .45rem;
    }

    .landing-flow {
        margin-top: 1rem;
        border-radius: 18px;
        border: 1px solid #dce8ed;
        background: #fff;
        padding: 1rem;
    }

    .landing-flow-head {
        font-family: 'Sora', sans-serif;
        font-size: 1.02rem;
        color: #16313d;
        margin-bottom: .8rem;
    }

    .landing-steps {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .65rem;
    }

    .landing-step {
        border: 1px solid #e4edf0;
        border-radius: 12px;
        padding: .7rem;
        background: #fafdfd;
    }

    .landing-step b {
        display: inline-flex;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        font-size: .78rem;
        background: #0f6f79;
        color: #fff;
        margin-bottom: .35rem;
    }

    @media (max-width: 960px) {
        .landing-hero-grid { grid-template-columns: 1fr; }
        .landing-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .landing-grid3 { grid-template-columns: 1fr; }
        .landing-steps { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 560px) {
        .landing-hero { padding: 1.1rem; border-radius: 18px; }
        .landing-stats { grid-template-columns: 1fr; }
        .landing-steps { grid-template-columns: 1fr; }
    }
</style>

<section class="landing-hero">
    <div class="landing-hero-grid">
        <div>
            <p class="landing-kicker">Smart Rental Platform</p>
            <h1 class="landing-title">Kelola Sewa Motor dari Booking Sampai Bagi Hasil dalam Satu Sistem</h1>
            <p class="landing-subtitle">
                Pengalaman rental motor yang lebih terstruktur: penyewa dapat mencari motor dengan cepat,
                pemilik memantau unit dan pendapatan, admin mengendalikan transaksi dan laporan secara menyeluruh.
            </p>

            <div class="landing-actions">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Buka Dashboard Admin</a>
                    @elseif(auth()->user()->role === 'owner')
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-primary">Buka Dashboard Pemilik</a>
                    @else
                        <a href="{{ route('renter.dashboard') }}" class="btn btn-primary">Buka Dashboard Penyewa</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
                    <a href="{{ route('register') }}" class="btn btn-ghost">Buat Akun Baru</a>
                @endauth
            </div>
        </div>

        <aside class="landing-side">
            <h3>Highlight Fitur</h3>
            <div class="landing-feature">Paket sewa baku: 1 hari, 7 hari, 30 hari</div>
            <div class="landing-feature">Harga disusun admin per merk dan tipe cc motor</div>
            <div class="landing-feature">Verifikasi pembayaran dan pemesanan terpusat oleh admin</div>
            <div class="landing-feature">Bagi hasil otomatis dan laporan transaksi lengkap</div>
        </aside>
    </div>

    <div class="landing-stats">
        <div class="landing-stat">
            <div class="num">3 Role</div>
            <div class="txt">Penyewa, Pemilik, Admin</div>
        </div>
        <div class="landing-stat">
            <div class="num">3 Paket</div>
            <div class="txt">Harian, Mingguan, Bulanan</div>
        </div>
        <div class="landing-stat">
            <div class="num">100%</div>
            <div class="txt">Riwayat Transaksi Tercatat</div>
        </div>
        <div class="landing-stat">
            <div class="num">Role Based</div>
            <div class="txt">Akses sesuai kewenangan</div>
        </div>
    </div>
</section>

<section class="landing-grid3">
    <article class="landing-role">
        <h3>Penyewa</h3>
        <p>Cari motor berdasarkan merk dan cc, pilih paket, kirim pembayaran, dan lihat status sewa tanpa proses yang rumit.</p>
    </article>
    <article class="landing-role">
        <h3>Pemilik</h3>
        <p>Titipkan banyak unit motor, pantau status armada secara realtime, serta monitor hasil bagi pendapatan rental.</p>
    </article>
    <article class="landing-role">
        <h3>Admin</h3>
        <p>Verifikasi motor, tetapkan harga sewa, validasi transaksi, dan susun laporan operasional serta pendapatan platform.</p>
    </article>
</section>

<section class="landing-flow">
    <div class="landing-flow-head">Alur Bisnis Singkat</div>
    <div class="landing-steps">
        <div class="landing-step">
            <b>1</b>
            <p>Pemilik menitipkan motor</p>
        </div>
        <div class="landing-step">
            <b>2</b>
            <p>Admin verifikasi unit dan harga sewa</p>
        </div>
        <div class="landing-step">
            <b>3</b>
            <p>Penyewa booking dan kirim pembayaran</p>
        </div>
        <div class="landing-step">
            <b>4</b>
            <p>Admin konfirmasi transaksi dan bagi hasil</p>
        </div>
    </div>
</section>
@endsection
