<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pemetaan ATM - Kecamatan Deli Tua</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
* { font-family: 'Inter', sans-serif; }
body { margin: 0; padding: 0; }
#map { height: calc(100vh - 60px); }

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
..topnav-links a:hover { background: #eff6ff !important; color: #1d4ed8 !important; }
.topnav-links a.active { background: #eff6ff; color: #1d4ed8; }
.topnav-links .btn-tambah {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white !important;
    padding: 7px 16px;
}
..topnav-links .btn-tambah:hover { opacity: 0.9 !important; background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }


.sidebar {
    position: absolute;
    top: 76px; right: 14px;
    z-index: 1000;
    background: white;
    border-radius: 14px;
    padding: 14px;
    box-shadow: 0 4px 24px rgba(59,130,246,0.10);
    width: 240px;
    max-height: calc(100vh - 90px);
    overflow-y: auto;
}
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 99px; }

.sidebar-header {
    cursor: pointer;
    user-select: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}
.sidebar-header h6 {
    margin: 0;
    font-size: 0.875rem;
    font-weight: 700;
    color: #1e293b;
    display: flex; align-items: center; gap: 7px;
}
.sidebar-header h6 .header-icon {
    background: #eff6ff;
    color: #3b82f6;
    width: 26px; height: 26px;
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem;
}
.sidebar-header:hover h6 { color: #3b82f6; }
#toggleIcon { font-size: 0.75rem; color: #94a3b8; transition: transform 0.3s; }
#toggleIcon.collapsed { transform: rotate(180deg); }

.sidebar .form-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 5px;
}
.sidebar .form-control,
.sidebar .form-select {
    font-size: 0.83rem;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    color: #334155;
}
.sidebar .form-control:focus,
.sidebar .form-select:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(147,197,253,0.25);
}


.btn-peta-primary {
    width: 100%;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px;
    font-size: 0.83rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.15s;
    margin-bottom: 7px;
}
.btn-peta-primary:hover { opacity: 0.9; }
.btn-peta-secondary {
    width: 100%;
    background: #f1f5f9;
    color: #475569;
    border: none;
    border-radius: 8px;
    padding: 8px;
    font-size: 0.83rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    margin-bottom: 7px;
}
.btn-peta-secondary:hover { background: #e2e8f0; }
.btn-peta-success {
    width: 100%;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px;
    font-size: 0.83rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.15s;
}
.btn-peta-success:hover { opacity: 0.9; }

#infoJumlah {
    text-align: center;
    font-size: 0.78rem;
    color: #94a3b8;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}
#infoJumlah b { color: #3b82f6; }

.legenda {
    position: absolute;
    top: 80px; left: 14px;
    z-index: 1000;
    background: white;
    border-radius: 14px;
    padding: 14px 16px;
    box-shadow: 0 4px 24px rgba(59,130,246,0.10);
    font-size: 0.78rem;
    min-width: 155px;
}
.legenda-title {
    font-size: 0.75rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
    display: flex; align-items: center; gap: 6px;
}
.legenda-title .leg-icon {
    background: #eff6ff; color: #3b82f6;
    width: 22px; height: 22px;
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem;
}
.legenda-section {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    margin: 8px 0 5px;
}
.legenda-item {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #475569;
    margin-bottom: 4px;
    font-size: 0.78rem;
}
.leg-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

#searchDropdown .search-item {
    padding: 9px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s;
}
#searchDropdown .search-item:hover { background: #f8fbff; }
#searchDropdown .search-item:last-child { border-bottom: none; }
#searchDropdown .item-name {
    font-weight: 600;
    font-size: 0.82rem;
    color: #1e293b;
}
#searchDropdown .item-sub {
    font-size: 0.73rem;
    color: #94a3b8;
    margin-top: 1px;
}
#searchDropdown .item-dot {
    width: 9px; height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 3px;
}
#searchDropdown .no-result {
    padding: 12px;
    color: #94a3b8;
    font-size: 0.8rem;
    text-align: center;
}
</style>
</head>
<body>

<nav class="topnav">
    <a href="/" class="topnav-brand">
        <div class="brand-icon"><i class="fas fa-map-marked-alt"></i></div>
        Pemetaan ATM Deli Tua
    </a>
    <div class="topnav-links">
        <a href="/dashboard"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="/" class="active"><i class="fas fa-map"></i> Peta</a>
        <a href="/about"><i class="fas fa-circle-info"></i> About</a>
        <a href="/atm/tambah" class="btn-tambah"><i class="fas fa-plus"></i> Tambah ATM</a>
    </div>
</nav>

<div class="sidebar" id="sidebarBox">
    <div class="sidebar-header" onclick="toggleSidebar()">
        <h6>
            <span class="header-icon"><i class="fas fa-filter"></i></span>
            Filter
        </h6>
        <i class="fas fa-chevron-up" id="toggleIcon"></i>
    </div>

    <div id="sidebarContent">
        <label class="form-label">Cari ATM</label>
        <div class="position-relative mb-2">
            <input type="text" id="searchATM" class="form-control form-control-sm"
                   placeholder="Nama bank / alamat..." autocomplete="off">
            <div id="searchDropdown"
                 class="position-absolute w-100 bg-white border rounded-3 shadow-sm"
                 style="z-index:9999;max-height:220px;overflow-y:auto;display:none;top:100%;left:0;">
            </div>
        </div>

        <label class="form-label">Bank</label>
        <select id="filterBank" class="form-select form-select-sm mb-2">
            <option value="">Semua Bank</option>
            <option>BRI</option><option>BNI</option><option>BCA</option>
            <option>Mandiri</option><option>BTN</option><option>BSI</option>
            <option>Bank Sumut</option><option>CIMB Niaga</option>
        </select>

        <label class="form-label">Kondisi</label>
        <select id="filterKondisi" class="form-select form-select-sm mb-3">
            <option value="">Semua Kondisi</option>
            <option>Aktif</option>
            <option>Tidak Aktif</option>
        </select>

        <button onclick="applyFilter()" class="btn-peta-primary">
            <i class="fas fa-search me-1"></i>Cari
        </button>
        <button onclick="resetFilter()" class="btn-peta-secondary">
            <i class="fas fa-redo me-1"></i>Reset
        </button>
        <button onclick="findNearest()" class="btn-peta-success">
            <i class="fas fa-location-dot me-1"></i>ATM Terdekat
        </button>

        <div id="infoJumlah"></div>
    </div>
</div>

<div id="map"></div>

<div class="legenda">
    <div class="legenda-title">
        <span class="leg-icon"><i class="fas fa-circle-info"></i></span>
        Legenda
    </div>
    <div class="legenda-section">Bank</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#003d99"></span> BRI</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#ff6600"></span> BNI</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#0066cc"></span> BCA</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#f59e0b"></span> Mandiri</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#009933"></span> BTN</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#006633"></span> BSI</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#dc2626"></span> Bank Sumut</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#db2777"></span> CIMB Niaga</div>
    <div class="legenda-item"><span class="leg-dot" style="background:#94a3b8"></span> Lainnya</div>
    <div class="legenda-section">Kondisi</div>
    <div class="legenda-item">
        <svg width="13" height="18" viewBox="0 0 28 38">
            <path d="M14 0C6.268 0 0 6.268 0 14c0 9.333 14 24 14 24S28 23.333 28 14C28 6.268 21.732 0 14 0z"
                fill="#3b82f6" stroke="white" stroke-width="2"/>
            <circle cx="14" cy="14" r="5" fill="white"/>
        </svg>
        Aktif
    </div>
    <div class="legenda-item">
        <svg width="13" height="18" viewBox="0 0 28 38">
            <path d="M14 0C6.268 0 0 6.268 0 14c0 9.333 14 24 14 24S28 23.333 28 14C28 6.268 21.732 0 14 0z"
                fill="#3b82f6" stroke="white" stroke-width="2" opacity="0.35"/>
            <circle cx="14" cy="14" r="5" fill="white" opacity="0.35"/>
        </svg>
        Tidak Aktif
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>

const map = L.map('map', { zoomControl: false }).setView([3.5951, 98.7503], 14);
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
    attribution: '© OpenStreetMap © CARTO'
}).addTo(map);
L.control.zoom({ position: 'bottomleft' }).addTo(map);

const bankColors = {
    'BRI':'#003d99','BNI':'#ff6600','BCA':'#0066cc',
    'Mandiri':'#f59e0b','BTN':'#009933','BSI':'#006633',
    'Bank Sumut':'#dc2626','CIMB Niaga':'#db2777','default':'#94a3b8'
};

function getBankColor(n) {
    for (const [k,c] of Object.entries(bankColors)) {
        if (k !== 'default' && n.includes(k)) return c;
    }
    return bankColors.default;
}

function getMarker(namaBank, kondisi) {
    const color = getBankColor(namaBank);
    const opacity = kondisi === 'Tidak Aktif' ? '0.35' : '1';
    return L.divIcon({
        html: `<div style="opacity:${opacity}">
            <svg width="28" height="38" viewBox="0 0 28 38" xmlns="http://www.w3.org/2000/svg">
                <path d="M14 0C6.268 0 0 6.268 0 14c0 9.333 14 24 14 24S28 23.333 28 14C28 6.268 21.732 0 14 0z"
                    fill="${color}" stroke="white" stroke-width="2"/>
                <circle cx="14" cy="14" r="5" fill="white"/>
            </svg>
        </div>`,
        iconSize: [28, 38],
        iconAnchor: [14, 38],
        popupAnchor: [0, -38],
        className: ''
    });
}

let atmLayer = null, allData = null, markerMap = [];

function renderATM(data, filterBank = '', filterKondisi = '') {
    if (atmLayer) map.removeLayer(atmLayer);
    markerMap = [];

    const filtered = {
        ...data,
        features: data.features.filter(f => {
            const p = f.properties;
            return (!filterBank || p.nama_bank.includes(filterBank)) &&
                   (!filterKondisi || p.kondisi === filterKondisi);
        })
    };

    document.getElementById('infoJumlah').innerHTML =
        `<i class="fas fa-location-dot me-1"></i> Total: <b>${filtered.features.length}</b> ATM`;

    atmLayer = L.geoJSON(filtered, {
        pointToLayer: (feature, latlng) =>
            L.marker(latlng, { icon: getMarker(feature.properties.nama_bank, feature.properties.kondisi) }),
        onEachFeature: (feature, layer) => {
            const p = feature.properties;
            const color = getBankColor(p.nama_bank);
            const badge = p.kondisi === 'Tidak Aktif'
                ? `<span style="background:#fff1f2;color:#f43f5e;padding:3px 8px;border-radius:99px;font-size:0.72rem;font-weight:600">Tidak Aktif</span>`
                : `<span style="background:#f0fdf4;color:#22c55e;padding:3px 8px;border-radius:99px;font-size:0.72rem;font-weight:600">Aktif</span>`;
            layer.bindPopup(`
                <div style="min-width:190px;font-family:'Inter',sans-serif">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px">
                        <div style="background:${color};width:10px;height:10px;border-radius:50%;flex-shrink:0"></div>
                        <span style="font-weight:700;font-size:0.88rem;color:#1e293b">${p.nama_bank}</span>
                    </div>
                    <div style="font-size:0.78rem;color:#64748b;line-height:1.8">
                        <div><b style="color:#334155">Jenis:</b> ${p.jenis_atm ?? '-'}</div>
                        <div><b style="color:#334155">Alamat:</b> ${p.alamat ?? '-'}</div>
                        <div><b style="color:#334155">Jam:</b> ${p.jam_operasi ?? '-'}</div>
                    </div>
                    <div style="margin-top:8px">${badge}</div>
                </div>
            `);
            markerMap.push({ feature, layer });
        }
    }).addTo(map);
}

function loadATM() {
    fetch('/api/atm')
        .then(r => r.json())
        .then(data => { allData = data; renderATM(allData); })
        .catch(err => console.error('Gagal load ATM:', err));
}

function applyFilter() {
    if (!allData) return;
    renderATM(allData, document.getElementById('filterBank').value, document.getElementById('filterKondisi').value);
}

function resetFilter() {
    document.getElementById('filterBank').value = '';
    document.getElementById('filterKondisi').value = '';
    document.getElementById('searchATM').value = '';
    searchDropdown.style.display = 'none';
    if (allData) renderATM(allData);
}

function findNearest() {
    map.locate({ setView: true, maxZoom: 16 });
    map.once('locationfound', e => {
        const { lat, lng } = e.latlng;
        L.marker([lat, lng]).addTo(map).bindPopup('📍 Lokasi Kamu').openPopup();
        fetch(`/api/nearest?lat=${lat}&lng=${lng}&radius=1000`)
            .then(r => r.json())
            .then(res => {
                if (!res.data.length) { alert('Tidak ada ATM dalam radius 1 km.'); return; }
                const atm = res.data[0];
                alert(`ATM Terdekat:\n🏦 ${atm.nama_bank}\n📍 ${atm.lokasi}\n📏 ${atm.jarak_meter} meter`);
            });
    });
    map.once('locationerror', () => alert('Gagal ambil lokasi. Izinkan akses lokasi di browser ya!'));
}

function toggleSidebar() {
    const content = document.getElementById('sidebarContent');
    const icon = document.getElementById('toggleIcon');
    if (content.style.display === 'none') {
        content.style.display = 'block';
        icon.classList.remove('collapsed');
    } else {
        content.style.display = 'none';
        icon.classList.add('collapsed');
    }
}

const searchInput = document.getElementById('searchATM');
const searchDropdown = document.getElementById('searchDropdown');

searchInput.addEventListener('input', function () {
    const keyword = this.value.trim().toLowerCase();
    searchDropdown.innerHTML = '';
    if (keyword.length < 2) { searchDropdown.style.display = 'none'; return; }
    if (!allData) return;

    const results = allData.features.filter(f => {
        const p = f.properties;
        return (p.nama_bank && p.nama_bank.toLowerCase().includes(keyword)) ||
               (p.alamat && p.alamat.toLowerCase().includes(keyword)) ||
               (p.jenis_atm && p.jenis_atm.toLowerCase().includes(keyword));
    });

    if (!results.length) {
        searchDropdown.innerHTML = `<div class="no-result"><i class="fas fa-circle-xmark me-1"></i>ATM tidak ditemukan</div>`;
        searchDropdown.style.display = 'block';
        return;
    }

    results.slice(0, 8).forEach(f => {
        const p = f.properties;
        const coords = f.geometry.coordinates;
        const color = getBankColor(p.nama_bank);
        const badgeHtml = p.kondisi === 'Tidak Aktif'
            ? `<span style="font-size:0.68rem;color:#f43f5e">● Tidak Aktif</span>`
            : `<span style="font-size:0.68rem;color:#22c55e">● Aktif</span>`;

        const item = document.createElement('div');
        item.className = 'search-item d-flex align-items-start gap-1';
        item.innerHTML = `
            <span class="item-dot" style="background:${color};margin-top:5px"></span>
            <div>
                <div class="item-name">${p.nama_bank}</div>
                <div class="item-sub">${p.alamat ?? '-'} &nbsp;${badgeHtml}</div>
            </div>`;
        item.addEventListener('click', () => {
            map.flyTo([coords[1], coords[0]], 17, { animate: true, duration: 1 });
            setTimeout(() => {
                const found = markerMap.find(m => m.feature === f);
                if (found) found.layer.openPopup();
            }, 1100);
            searchInput.value = p.nama_bank;
            searchDropdown.style.display = 'none';
        });
        searchDropdown.appendChild(item);
    });
    searchDropdown.style.display = 'block';
});

document.addEventListener('click', e => {
    if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
        searchDropdown.style.display = 'none';
    }
});

loadATM();
</script>
</body>
</html>