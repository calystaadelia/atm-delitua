<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About - Pemetaan ATM Deli Tua</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
* { font-family: 'Inter', sans-serif; }
body { margin: 0; padding: 0; background: #f8fafc; min-height: 100vh; }

/* NAVBAR — sama persis sama peta */
.topnav {
    background: white;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    box-shadow: 0 1px 12px rgba(59,130,246,0.08);
    position: sticky;
    top: 0;
    z-index: 1001;
}
.topnav-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 1rem;
    color: #1e40af;
    text-decoration: none;
}
.topnav-brand .brand-icon {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    width: 34px; height: 34px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem;
}
.topnav-links {
    display: flex;
    align-items: center;
    gap: 4px;
}
.topnav-links a {
    text-decoration: none;
    color: #64748b;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 7px 14px;
    border-radius: 8px;
    transition: all 0.15s;
    display: flex; align-items: center; gap: 6px;
}
.topnav-links a:hover { background: #eff6ff; color: #1d4ed8; }
.topnav-links a.active { background: #eff6ff; color: #1d4ed8; }
.topnav-links .btn-tambah {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white !important;
    padding: 7px 16px;
}
.topnav-links .btn-tambah:hover { opacity: 0.9 !important; background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }
/* CONTENT */
.about-wrapper {
    max-width: 560px;
    margin: 48px auto;
    padding: 0 16px;
}

.about-card {
    background: white;
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(59,130,246,0.10);
    padding: 36px 32px;
    text-align: center;
}

/* FOTO */
.photo-wrapper {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    margin: 0 auto 20px;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 3px solid #bfdbfe;
}
.photo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.photo-placeholder {
    font-size: 2.5rem;
    color: #93c5fd;
}

/* NAMA & BADGE */
.about-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
}
.about-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 5px 14px;
    border-radius: 99px;
    margin-bottom: 20px;
}

/* DIVIDER */
.about-divider {
    border: none;
    border-top: 1px solid #f1f5f9;
    margin: 20px 0;
}

/* INFO ITEMS */
.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    border-radius: 10px;
    background: #f8fafc;
    margin-bottom: 8px;
    text-align: left;
}
.info-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #eff6ff;
    color: #3b82f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}
.info-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    margin-bottom: 1px;
}
.info-value {
    font-size: 0.84rem;
    font-weight: 500;
    color: #334155;
}

/* PROJECT INFO */
.project-card {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border-radius: 12px;
    padding: 16px;
    margin-top: 20px;
    text-align: left;
}
.project-title {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #3b82f6;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.project-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: #1e40af;
    margin-bottom: 4px;
}
.project-desc {
    font-size: 0.78rem;
    color: #4b72b0;
    line-height: 1.6;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="topnav">
    <a href="/" class="topnav-brand">
        <div class="brand-icon"><i class="fas fa-map-marked-alt"></i></div>
        Pemetaan ATM Deli Tua
    </a>
    <div class="topnav-links">
        <a href="/dashboard"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="/"><i class="fas fa-map"></i> Peta</a>
        <a href="/about" class="active"><i class="fas fa-circle-info"></i> About</a>
        <a href="/atm/tambah" class="btn-tambah"><i class="fas fa-plus"></i> Tambah ATM</a>
    </div>
</nav>

<div class="about-wrapper">
    <div class="about-card">

        
        <div class="photo-wrapper">
            <img src="{{ asset('images/foto.jpg') }}" alt="Foto">
            </div>
        </div>

       
        <div class="about-name">Calysta Adelia Putri Zulfa</div>
        <div class="about-badge">
            <i class="fas fa-graduation-cap"></i>
            Teknik Informatika
        </div>

        <hr class="about-divider">

    
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-university"></i></div>
            <div>
                <div class="info-label">Institusi</div>
                <div class="info-value">Politeknik Negeri Medan</div>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <div>
                <div class="info-label">Email</div>
                <div class="info-value">calystaadeliaputrizulfa@students.polmed.ac.id</div>
            </div>
        </div>

        <div class="project-card">
            <div class="project-title">
                <i class="fas fa-map-marked-alt"></i> Tentang Proyek
            </div>
            <div class="project-name">Pemetaan ATM Kecamatan Deli Tua</div>
            <div class="project-desc">
                Sistem pemetaan lokasi ATM di Kecamatan Deli Tua berbasis web menggunakan
                Laravel dan Leaflet.js, yaitu menampilkan sebaran ATM, kondisi, serta fitur pencarian
                dan navigasi ke ATM terdekat.
            </div>
        </div>

    </div>
</div>

</body>
</html>