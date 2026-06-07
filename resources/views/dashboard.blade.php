<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pemetaan ATM Deli Tua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * { font-family: 'Inter', sans-serif; }
        body { background: #f0f5ff; margin: 0; }

      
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
            z-index: 100;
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
        .topnav-links .btn-tambah:hover { opacity: 0.9; background: linear-gradient(135deg, #3b82f6, #1d4ed8); }

        
        .page-header {
            padding: 28px 28px 0;
        }
        .page-header h4 {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
        }
        .page-header p {
            color: #94a3b8;
            font-size: 0.875rem;
            margin: 0;
        }

     
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 8px rgba(59,130,246,0.07);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59,130,246,0.12);
        }
        .stat-card .stat-label { font-size: 0.78rem; color: #94a3b8; font-weight: 500; margin-bottom: 4px; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color: #1e293b; line-height: 1; }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .stat-card.s-blue  .stat-icon { background: #eff6ff; color: #3b82f6; }
        .stat-card.s-green .stat-icon { background: #f0fdf4; color: #22c55e; }
        .stat-card.s-red   .stat-icon { background: #fff1f2; color: #f43f5e; }
        .stat-card.s-amber .stat-icon { background: #fffbeb; color: #f59e0b; }
        .stat-card.s-indigo .stat-icon { background: #eef2ff; color: #6366f1; }
        .stat-card .stat-bar {
            height: 3px;
            border-radius: 99px;
            margin-top: 14px;
        }
        .stat-card.s-blue  .stat-bar { background: linear-gradient(90deg, #93c5fd, #3b82f6); }
        .stat-card.s-green .stat-bar { background: linear-gradient(90deg, #86efac, #22c55e); }
        .stat-card.s-red   .stat-bar { background: linear-gradient(90deg, #fda4af, #f43f5e); }
        .stat-card.s-amber .stat-bar { background: linear-gradient(90deg, #fcd34d, #f59e0b); }
        .stat-card.s-indigo .stat-bar { background: linear-gradient(90deg, #a5b4fc, #6366f1); }

        .chart-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 8px rgba(59,130,246,0.07);
            height: 100%;
        }
        .chart-card .card-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .chart-card .card-title .title-icon {
            width: 28px; height: 28px;
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem;
        }

        
        .tabel-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 8px rgba(59,130,246,0.07);
        }
        .tabel-card .table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            font-weight: 600;
            border-bottom: 1px solid #f1f5f9;
            padding: 10px 12px;
        }
        .tabel-card .table td {
            font-size: 0.855rem;
            color: #334155;
            padding: 11px 12px;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }
        .tabel-card .table tr:hover td { background: #f8fbff; }
        .badge-jenis {
            font-size: 0.72rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        #searchTabel {
            max-width: 240px;
            font-size: 0.85rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 6px 12px 6px 34px;
            background: #f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.868-3.834zm-5.242 1.156a5 5 0 1 1 0-10 5 5 0 0 1 0 10z'/%3E%3C/svg%3E") no-repeat 10px center;
        }
        #searchTabel:focus { outline: none; border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(147,197,253,0.3); }

        .btn-page {
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-page:hover { background: #eff6ff; border-color: #93c5fd; color: #1d4ed8; }
        .btn-page.active { background: #3b82f6; color: white; border-color: #3b82f6; }

        
        footer { font-size: 0.78rem; color: #cbd5e1; text-align: center; padding: 20px 0 28px; }
    </style>
</head>
<body>


<nav class="topnav">
    <a href="/" class="topnav-brand">
        <div class="brand-icon"><i class="fas fa-map-marked-alt"></i></div>
        Pemetaan ATM Deli Tua
    </a>
    <div class="topnav-links">
    <a href="/dashboard" class="active"><i class="fas fa-chart-bar"></i> Dashboard</a>
    <a href="/"><i class="fas fa-map"></i> Peta</a>
    <a href="/about"><i class="fas fa-circle-info"></i> About</a>
    <a href="/atm/tambah" class="btn-tambah"><i class="fas fa-plus"></i> Tambah ATM</a>
</div>
</nav>


<div class="page-header mt-4 mb-3 px-4">
    <h4><i class="fas fa-chart-bar me-2" style="color:#3b82f6"></i>Dashboard ATM</h4>
    <p>Kecamatan Deli Tua &nbsp;·&nbsp; Ringkasan data persebaran ATM</p>
</div>

<div class="container-fluid px-4">

  
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="stat-card s-blue">
                <div>
                    <div class="stat-label">Total ATM</div>
                    <div class="stat-value" id="totalATM">-</div>
                    <div class="stat-bar mt-3"></div>
                </div>
                <div class="stat-icon"><i class="fas fa-building-columns"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card s-green">
                <div>
                    <div class="stat-label">ATM Aktif</div>
                    <div class="stat-value" id="totalAktif">-</div>
                    <div class="stat-bar mt-3"></div>
                </div>
                <div class="stat-icon"><i class="fas fa-circle-check"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card s-red">
                <div>
                    <div class="stat-label">Tidak Aktif</div>
                    <div class="stat-value" id="totalTidakAktif">-</div>
                    <div class="stat-bar mt-3"></div>
                </div>
                <div class="stat-icon"><i class="fas fa-circle-xmark"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card s-amber">
                <div>
                    <div class="stat-label">ATM 24 Jam</div>
                    <div class="stat-value" id="total24Jam">-</div>
                    <div class="stat-bar mt-3"></div>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card s-indigo">
                <div>
                    <div class="stat-label">Jumlah Bank</div>
                    <div class="stat-value" id="totalBank">-</div>
                    <div class="stat-bar mt-3"></div>
                </div>
                <div class="stat-icon"><i class="fas fa-landmark"></i></div>
            </div>
        </div>
    </div>


    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="chart-card">
                <div class="card-title">
                    <div class="title-icon" style="background:#eff6ff;color:#3b82f6">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    ATM per Jenis Lokasi
                </div>
                <div style="height:210px;position:relative">
                    <canvas id="chartJenis"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="chart-card">
                <div class="card-title">
                    <div class="title-icon" style="background:#f0fdf4;color:#22c55e">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    ATM per Bank
                </div>
                <div style="height:210px;position:relative">
                    <canvas id="chartBank"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="chart-card">
                <div class="card-title">
                    <div class="title-icon" style="background:#fff1f2;color:#f43f5e">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    Kondisi ATM
                </div>
                <div style="height:210px;position:relative">
                    <canvas id="chartKondisi"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="tabel-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <div class="fw-semibold" style="color:#1e293b;font-size:0.9rem">
                    <i class="fas fa-table me-2" style="color:#3b82f6"></i>Daftar ATM
                </div>
                <div style="font-size:0.78rem;color:#94a3b8" id="infoTabel"></div>
            </div>
            <input type="text" id="searchTabel" placeholder="Cari nama bank / alamat..."
                   oninput="filterTabel(this.value)">
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Bank</th>
                        <th>Alamat</th>
                        <th>Jenis Lokasi</th>
                        <th>Jam Operasional</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelATM">
                    <tr><td colspan="7" class="text-center text-muted py-4">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end gap-1 mt-3" id="paginasi"></div>
    </div>

</div>

<footer>© 2025 Pemetaan ATM Kecamatan Deli Tua &nbsp;·&nbsp; Sistem Informasi Geografis</footer>

<script>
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
function getNamaPendek(n) {
    if (n.includes('BRI')) return 'BRI';
    if (n.includes('BNI')) return 'BNI';
    if (n.includes('BCA') || n.includes('Central Asia')) return 'BCA';
    if (n.includes('Mandiri')) return 'Mandiri';
    if (n.includes('CIMB')) return 'CIMB Niaga';
    if (n.includes('Sumut')) return 'Bank Sumut';
    if (n.includes('BTN')) return 'BTN';
    if (n.includes('BSI')) return 'BSI';
    return n;
}
const jenisStyle = {
    'Minimarket' : { bg:'#eff6ff', color:'#3b82f6' },
    'Bank'       : { bg:'#f0fdf4', color:'#22c55e' },
    'Pinggir Jalan': { bg:'#fffbeb', color:'#f59e0b' },
};
function badgeJenis(j) {
    const s = jenisStyle[j] || { bg:'#f1f5f9', color:'#64748b' };
    return `<span class="badge-jenis" style="background:${s.bg};color:${s.color}">${j||'-'}</span>`;
}

let allRows = [], filteredRows = [], currentPage = 1;
const perPage = 10;

function renderTabel(data) { filteredRows = data; currentPage = 1; tampilHalaman(); }

function tampilHalaman() {
    const start = (currentPage-1)*perPage, end = start+perPage;
    const slice = filteredRows.slice(start, end);
    const tbody = document.getElementById('tabelATM');
    if (!slice.length) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>`;
        document.getElementById('paginasi').innerHTML = '';
        return;
    }
    tbody.innerHTML = slice.map((p,i) => {
        const no = start+i+1;
        const status = p.kondisi === 'Tidak Aktif'
            ? `<span class="badge-jenis" style="background:#fff1f2;color:#f43f5e">Tidak Aktif</span>`
            : `<span class="badge-jenis" style="background:#f0fdf4;color:#22c55e">Aktif</span>`;
        return `<tr>
            <td style="color:#94a3b8">${no}</td>
            <td><span style="font-weight:600">${p.nama_bank}</span></td>
            <td><span style="color:#94a3b8;font-size:0.82rem">${p.alamat||'-'}</span></td>
            <td>${badgeJenis(p.jenis_atm)}</td>
            <td>${p.jam_operasi||'-'}</td>
            <td>${status}</td>
            <td>
                <a href="/atm/${p.id}/edit"
                   style="background:#eff6ff;color:#3b82f6;border:none;border-radius:7px;padding:4px 9px;font-size:0.78rem;text-decoration:none;margin-right:4px">
                    <i class="fas fa-pen"></i>
                </a>
                <button onclick="hapusATM(${p.id})"
                   style="background:#fff1f2;color:#f43f5e;border:none;border-radius:7px;padding:4px 9px;font-size:0.78rem;cursor:pointer">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
    document.getElementById('infoTabel').textContent =
        `${start+1}–${Math.min(end,filteredRows.length)} dari ${filteredRows.length} ATM`;
    renderPaginasi();
}

function renderPaginasi() {
    const total = Math.ceil(filteredRows.length/perPage);
    const div = document.getElementById('paginasi');
    if (total <= 1) { div.innerHTML=''; return; }
    div.innerHTML = Array.from({length:total},(_,i)=>
        `<button class="btn-page ${i+1===currentPage?'active':''}" onclick="goPage(${i+1})">${i+1}</button>`
    ).join('');
}

function goPage(n) { currentPage=n; tampilHalaman(); }

function filterTabel(kw) {
    const k = kw.toLowerCase();
    renderTabel(allRows.filter(p =>
        (p.nama_bank&&p.nama_bank.toLowerCase().includes(k)) ||
        (p.alamat&&p.alamat.toLowerCase().includes(k)) ||
        (p.jenis_atm&&p.jenis_atm.toLowerCase().includes(k))
    ));
}

function hapusATM(id) {
    if (!confirm('Yakin ingin menghapus ATM ini?')) return;
    fetch(`/atm/${id}`, {
        method:'DELETE',
        headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''}
    }).then(r => { if(r.ok){alert('Berhasil dihapus.');loadDashboard();}else alert('Gagal.'); });
}

async function loadDashboard() {
    const res = await fetch('/api/atm');
    const geo = await res.json();
    const props = geo.features.map(f=>({...f.properties}));

    document.getElementById('totalATM').textContent = props.length;
    const aktif = props.filter(p=>p.kondisi!=='Tidak Aktif').length;
    const tidakAktif = props.filter(p=>p.kondisi==='Tidak Aktif').length;
    document.getElementById('totalAktif').textContent = aktif;
    document.getElementById('totalTidakAktif').textContent = tidakAktif;
    document.getElementById('total24Jam').textContent = props.filter(p=>p.jam_operasi==='24 Jam').length;
    document.getElementById('totalBank').textContent = new Set(props.map(p=>getNamaPendek(p.nama_bank))).size;


    const jenis = {};
    props.forEach(p=>{ const j=p.jenis_atm||'Lainnya'; jenis[j]=(jenis[j]||0)+1; });
    new Chart(document.getElementById('chartJenis'),{
        type:'doughnut',
        data:{ labels:Object.keys(jenis), datasets:[{
            data:Object.values(jenis),
            backgroundColor:['#3b82f6','#22c55e','#f59e0b','#f43f5e','#6366f1'],
            borderWidth:0, hoverOffset:6
        }]},
        options:{responsive:true,maintainAspectRatio:false,
            plugins:{legend:{position:'bottom',labels:{font:{size:11},padding:12}}},
            cutout:'65%'}
    });

    // Chart Bank
    const bank = {};
    props.forEach(p=>{ const b=getNamaPendek(p.nama_bank||'Lainnya'); bank[b]=(bank[b]||0)+1; });
    const bl = Object.keys(bank);
    new Chart(document.getElementById('chartBank'),{
        type:'bar',
        data:{ labels:bl, datasets:[{
            label:'Jumlah ATM',
            data:Object.values(bank),
            backgroundColor: bl.map(b=>getBankColor(b)+'cc'),
            borderColor: bl.map(b=>getBankColor(b)),
            borderWidth:2, borderRadius:8,
        }]},
        options:{responsive:true,maintainAspectRatio:false,
            plugins:{legend:{display:false}},
            scales:{y:{beginAtZero:true,ticks:{stepSize:1},grid:{color:'#f1f5f9'}},
                    x:{grid:{display:false}}}}
    });
    
    new Chart(document.getElementById('chartKondisi'),{
        type:'doughnut',
        data:{labels:['Aktif','Tidak Aktif'],datasets:[{
            data:[aktif,tidakAktif],
            backgroundColor:['#22c55e','#f43f5e'],
            borderWidth:0, hoverOffset:6
        }]},
        options:{responsive:true,maintainAspectRatio:false,
            plugins:{legend:{position:'bottom',labels:{font:{size:11},padding:12}}},
            cutout:'65%'}
    });

    allRows = props;
    renderTabel(allRows);
}

loadDashboard();
</script>
</body>
</html>