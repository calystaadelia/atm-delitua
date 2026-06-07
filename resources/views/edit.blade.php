<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit ATM - Pemetaan ATM Deli Tua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { margin: 0; padding: 0; background: #f8fafc; min-height: 100vh; }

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
        .topnav-links a:hover { background: #eff6ff !important; color: #1d4ed8 !important; }
        .topnav-links a.active { background: #eff6ff; color: #1d4ed8; }
        .topnav-links .btn-tambah {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white !important;
            padding: 7px 16px;
        }
        .topnav-links .btn-tambah:hover { opacity: 0.9 !important; background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }

        /* CONTENT */
        .form-wrapper {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 16px;
        }
        .form-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(59,130,246,0.10);
            overflow: hidden;
        }
        .form-card-header {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            padding: 20px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .form-card-header .header-icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            color: white;
        }
        .form-card-header h5 {
            margin: 0;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }
        .form-card-header p {
            margin: 0;
            color: rgba(255,255,255,0.75);
            font-size: 0.78rem;
        }
        .form-card-body {
            padding: 28px;
        }
        .field-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .field-label i { color: #93c5fd; font-size: 0.7rem; }
        .field-group { margin-bottom: 18px; }
        .form-control, .form-select {
            font-size: 0.85rem;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            color: #334155;
            padding: 9px 14px;
            transition: all 0.15s;
            background: #f8fafc;
        }
        .form-control:focus, .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(147,197,253,0.25);
            background: white;
            outline: none;
        }
        textarea.form-control { resize: none; }
        .map-wrapper {
            border-radius: 12px;
            overflow: hidden;
            border: 1.5px solid #e2e8f0;
            margin-bottom: 10px;
        }
        #map { height: 260px; }
        .coord-box {
            display: flex;
            gap: 10px;
            margin-bottom: 6px;
        }
        .coord-box .form-control {
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.82rem;
        }
        .coord-hint {
            font-size: 0.75rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
        }
        .form-divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 20px 0;
        }
        .btn-simpan {
            flex: 1;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s;
            display: flex; align-items: center; justify-content: center; gap: 7px;
        }
        .btn-simpan:hover { opacity: 0.9; }
        .btn-batal {
            flex: 1;
            background: #f1f5f9;
            color: #64748b;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 7px;
        }
        .btn-batal:hover { background: #e2e8f0; color: #475569; }
        .alert-sukses {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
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
        <a href="/"><i class="fas fa-map"></i> Peta</a>
        <a href="/about"><i class="fas fa-circle-info"></i> About</a>
        <a href="/atm/tambah" class="btn-tambah"><i class="fas fa-plus"></i> Tambah ATM</a>
    </div>
</nav>

<div class="form-wrapper">
    <div class="form-card">

        
        <div class="form-card-header">
            <div class="header-icon"><i class="fas fa-pen"></i></div>
            <div>
                <h5>Edit ATM</h5>
                <p>Ubah detail dan lokasi ATM {{ $atm->nama_bank }}</p>
            </div>
        </div>

        <div class="form-card-body">

            @if(session('success'))
                <div class="alert-sukses">
                    <i class="fas fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="/atm/{{ $atm->id }}">
                @csrf
                @method('PUT')

                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-building-columns"></i> Nama Bank
                    </div>
                    <select name="nama_bank" class="form-select" required>
                        <option value="">-- Pilih Bank --</option>
                        @foreach(['BRI','BNI','BCA','Mandiri','BTN','BSI','Bank Sumut','CIMB Niaga'] as $bank)
                            <option value="{{ $bank }}" {{ $atm->nama_bank == $bank ? 'selected' : '' }}>
                                {{ $bank }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-store"></i> Jenis Lokasi
                    </div>
                    <input type="text" name="jenis_lokasi" class="form-control"
                           placeholder="cth: Minimarket, Mall, Pinggir Jalan"
                           value="{{ $atm->jenis_lokasi }}">
                </div>

                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-location-dot"></i> Alamat / Lokasi
                    </div>
                    <textarea name="lokasi" class="form-control" rows="3"
                              placeholder="Alamat lengkap ATM">{{ $atm->lokasi }}</textarea>
                </div>

                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-clock"></i> Jam Operasional
                    </div>
                    <input type="text" name="jam_operasional" class="form-control"
                           placeholder="cth: 24 Jam"
                           value="{{ $atm->jam_operasional }}">
                </div>

                <hr class="form-divider">

                <div class="field-label mb-2">
                    <i class="fas fa-map-pin"></i> Pilih Lokasi di Peta
                </div>
                <div class="map-wrapper">
                    <div id="map"></div>
                </div>
                <div class="coord-box">
                    <input type="number" step="any" name="latitude" id="latitude"
                           class="form-control" placeholder="Latitude"
                           value="{{ $atm->latitude }}" readonly required>
                    <input type="number" step="any" name="longitude" id="longitude"
                           class="form-control" placeholder="Longitude"
                           value="{{ $atm->longitude }}" readonly required>
                </div>
                <div class="coord-hint">
                    <i class="fas fa-circle-info"></i>
                    Klik titik di peta untuk mengubah koordinat
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-simpan">
                        <i class="fas fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="/dashboard" class="btn-batal">
                        <i class="fas fa-xmark"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const lat = {{ $atm->latitude }};
    const lng = {{ $atm->longitude }};

    const map = L.map('map').setView([lat, lng], 17);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap © CARTO'
    }).addTo(map);

    const bankColors = {
        'BRI':'#003d99','BNI':'#ff6600','BCA':'#0066cc',
        'Mandiri':'#f59e0b','BTN':'#009933','BSI':'#006633',
        'Bank Sumut':'#dc2626','CIMB Niaga':'#db2777'
    };

    function getIcon(bankName) {
        const color = bankColors[bankName] || '#3b82f6';
        return L.divIcon({
            html: `<svg width="28" height="38" viewBox="0 0 28 38" xmlns="http://www.w3.org/2000/svg">
                <path d="M14 0C6.268 0 0 6.268 0 14c0 9.333 14 24 14 24S28 23.333 28 14C28 6.268 21.732 0 14 0z"
                    fill="${color}" stroke="white" stroke-width="2"/>
                <circle cx="14" cy="14" r="5" fill="white"/>
            </svg>`,
            iconSize: [28, 38],
            iconAnchor: [14, 38],
            className: ''
        });
    }

    let marker = L.marker([lat, lng], {
        icon: getIcon('{{ $atm->nama_bank }}')
    }).addTo(map);

    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        if (marker) map.removeLayer(marker);

        const bankSelect = document.querySelector('select[name="nama_bank"]');
        marker = L.marker([lat, lng], {
            icon: getIcon(bankSelect.value)
        }).addTo(map);
    });

    document.querySelector('select[name="nama_bank"]').addEventListener('change', function() {
        if (marker) {
            marker.setIcon(getIcon(this.value));
        }
    });
</script>

</body>
</html>