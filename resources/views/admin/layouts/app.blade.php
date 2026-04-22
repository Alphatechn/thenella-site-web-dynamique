<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — THENELLA Ministries</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root{
        --primary:#8B4513;--secondary:#DAA520;--dark:#2C1810;
        --sidebar-w:260px;--white:#fff;--light:#F8F5F0;
        --text:#333;--text-light:#777;--danger:#dc3545;--success:#28a745;
        --shadow:0 2px 10px rgba(0,0,0,.08);
    }
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Poppins',sans-serif;background:#f1ede8;color:var(--text);display:flex;min-height:100vh}
    /* SIDEBAR */
    .sidebar{width:var(--sidebar-w);background:var(--dark);color:#fff;display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;overflow-y:auto}
    .sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:12px}
    .sidebar-brand .logo-text{font-size:1.3rem;font-weight:700;color:#fff;letter-spacing:.5px}
    .sidebar-brand .logo-text span{color:var(--secondary)}
    .sidebar-brand small{display:block;color:rgba(255,255,255,.5);font-size:.7rem;margin-top:2px}
    .sidebar-nav{flex:1;padding:20px 0}
    .nav-section{padding:8px 20px 4px;font-size:.65rem;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.4);font-weight:600}
    .sidebar-nav a{display:flex;align-items:center;gap:12px;padding:11px 20px;color:rgba(255,255,255,.75);text-decoration:none;font-size:.88rem;transition:all .2s;border-left:3px solid transparent}
    .sidebar-nav a:hover,.sidebar-nav a.active{background:rgba(255,255,255,.08);color:#fff;border-left-color:var(--secondary)}
    .sidebar-nav a i{width:18px;text-align:center;font-size:.9rem;color:rgba(255,255,255,.5)}
    .sidebar-nav a:hover i,.sidebar-nav a.active i{color:var(--secondary)}
    .sidebar-footer{padding:20px;border-top:1px solid rgba(255,255,255,.1)}
    .sidebar-footer form button{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.6);background:none;border:none;cursor:pointer;font-size:.85rem;font-family:'Poppins',sans-serif;padding:8px 0;transition:.2s;width:100%}
    .sidebar-footer form button:hover{color:#fff}
    /* MAIN */
    .main-wrapper{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh}
    .topbar{background:var(--white);border-bottom:1px solid #e8e0d8;padding:0 30px;height:64px;display:flex;align-items:center;justify-content:space-between;box-shadow:var(--shadow);position:sticky;top:0;z-index:50}
    .hamburger{display:none;cursor:pointer;font-size:1.2rem;color:var(--primary);padding:8px;border-radius:4px;transition:.2s}
    .hamburger:hover{background:rgba(139,69,19,.1)}
    .topbar-title{font-size:1.1rem;font-weight:600;color:var(--dark)}
    .topbar-right{display:flex;align-items:center;gap:20px}
    .topbar-right .user-name{font-size:.88rem;color:var(--text-light);font-weight:500}
    .topbar-right .view-site{font-size:.82rem;background:var(--primary);color:#fff;padding:6px 14px;border-radius:20px;text-decoration:none;transition:.2s}
    .topbar-right .view-site:hover{background:var(--secondary);color:var(--dark)}
    .main-content{padding:30px;flex:1}
    /* ALERTS */
    .alert{padding:12px 18px;border-radius:8px;margin-bottom:20px;font-size:.9rem;font-weight:500}
    .alert-success{background:#d4edda;border:1px solid #c3e6cb;color:#155724}
    .alert-danger{background:#f8d7da;border:1px solid #f5c6cb;color:#721c24}
    /* CARD */
    .card{background:var(--white);border-radius:12px;box-shadow:var(--shadow);padding:24px;margin-bottom:24px}
    .card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #f0e8e0}
    .card-title{font-size:1rem;font-weight:600;color:var(--dark)}
    /* FORMS */
    .form-group{margin-bottom:20px}
    .form-group label{display:block;margin-bottom:6px;font-size:.88rem;font-weight:500;color:var(--dark)}
    .form-group input,.form-group textarea,.form-group select{width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-family:'Poppins',sans-serif;font-size:.9rem;transition:.2s;background:#fafafa}
    .form-group input:focus,.form-group textarea:focus,.form-group select:focus{outline:none;border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(139,69,19,.1)}
    .form-group .error{color:var(--danger);font-size:.8rem;margin-top:4px}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .form-row.three{grid-template-columns:1fr 1fr 1fr}
    /* BUTTONS */
    .btn{display:inline-flex;align-items:center;gap:8px;padding:9px 20px;border-radius:8px;font-family:'Poppins',sans-serif;font-size:.88rem;font-weight:500;cursor:pointer;border:none;text-decoration:none;transition:.2s}
    .btn-primary{background:var(--primary);color:#fff}
    .btn-primary:hover{background:#7a3a0f}
    .btn-secondary{background:#6c757d;color:#fff}
    .btn-secondary:hover{background:#5a6268}
    .btn-danger{background:var(--danger);color:#fff}
    .btn-danger:hover{background:#c82333}
    .btn-success{background:var(--success);color:#fff}
    .btn-success:hover{background:#218838}
    .btn-warning{background:#ffc107;color:var(--dark)}
    .btn-warning:hover{background:#e0a800}
    .btn-sm{padding:5px 12px;font-size:.8rem}
    .btn-outline-primary{background:transparent;border:1px solid var(--primary);color:var(--primary)}
    .btn-outline-primary:hover{background:var(--primary);color:#fff}
    /* TABLE */
    .table-responsive{overflow-x:auto}
    table{width:100%;border-collapse:collapse}
    thead tr{background:#f8f0e8}
    th,td{padding:12px 16px;text-align:left;border-bottom:1px solid #f0e0d0;font-size:.88rem}
    th{font-weight:600;color:var(--dark);font-size:.8rem;text-transform:uppercase;letter-spacing:.5px}
    tr:hover{background:#fdf8f3}
    /* BADGE */
    .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:600}
    .badge-pending{background:#fff3cd;color:#856404}
    .badge-confirmed{background:#d4edda;color:#155724}
    .badge-cancelled{background:#f8d7da;color:#721c24}
    /* IMG PREVIEW */
    .img-preview{max-width:120px;max-height:120px;object-fit:cover;border-radius:8px;border:2px solid #e0d0c0;display:block;margin-top:8px}
    /* STAT CARDS */
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:20px;margin-bottom:28px}
    .stat-card{background:var(--white);border-radius:12px;padding:20px;box-shadow:var(--shadow);display:flex;flex-direction:column;gap:8px}
    .stat-card .stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem}
    .stat-card .stat-num{font-size:1.8rem;font-weight:700;color:var(--dark)}
    .stat-card .stat-label{font-size:.8rem;color:var(--text-light);font-weight:500}
    /* ICON-PICKER HINT */
    .icon-hint{font-size:.75rem;color:var(--text-light);margin-top:4px}
    /* REPEATER */
    .repeater-item{border:1px solid #e0d0c0;border-radius:8px;padding:16px;margin-bottom:12px;background:#fdf8f3;position:relative}
    .repeater-remove{position:absolute;top:12px;right:12px;background:none;border:none;color:var(--danger);cursor:pointer;font-size:1rem}
    /* RESPONSIVE */
    @media(max-width:768px){
        .hamburger{display:block}
        .sidebar{transform:translateX(-100%);transition:.3s;z-index:100}
        .sidebar.show{transform:translateX(0)}
        .sidebar-overlay{display:block}
        .main-wrapper{margin-left:0}
        .topbar{padding:0 20px}
        .topbar-title{font-size:1rem}
        .topbar-right .user-name{display:none}
        .topbar-right .view-site{font-size:.75rem;padding:5px 10px}
        .main-content{padding:20px}
        .card{padding:20px}
        .card-header{flex-direction:column;gap:10px;align-items:flex-start}
        .stats-grid{grid-template-columns:1fr}
        .form-row{grid-template-columns:1fr}
        .form-row.three{grid-template-columns:1fr}
        .table-responsive{overflow-x:auto;-webkit-overflow-scrolling:touch}
        table{min-width:600px}
        .sidebar-brand{padding:20px}
        .sidebar-brand .logo-text{font-size:1.1rem}
        .sidebar-nav a{padding:12px 20px;font-size:.85rem}
        .sidebar-nav a i{font-size:.85rem}
    }
    @media(max-width:576px){
        .topbar{height:56px;padding:0 15px}
        .topbar-title{font-size:.9rem}
        .main-content{padding:15px}
        .card{padding:16px}
        .card-title{font-size:.95rem}
        .btn{font-size:.8rem;padding:8px 16px}
        .btn-sm{font-size:.75rem;padding:4px 8px}
        .form-group input,.form-group textarea,.form-group select{font-size:.85rem;padding:8px 12px}
        .form-group label{font-size:.8rem}
        .alert{font-size:.8rem;padding:10px 14px}
        th,td{padding:8px 12px;font-size:.8rem}
        .stat-card{padding:16px}
        .stat-card .stat-num{font-size:1.5rem}
        .stat-card .stat-label{font-size:.75rem}
        .sidebar-brand .logo-text{font-size:1rem}
        .sidebar-brand small{font-size:.65rem}
        .nav-section{font-size:.6rem}
        .sidebar-nav a{font-size:.8rem;padding:10px 20px}
        .sidebar-nav a i{font-size:.8rem}
        .sidebar-footer form button{font-size:.8rem}
    }
    </style>
    @stack('styles')
</head>
<body>
{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div>
            <div class="logo-text">THEN<span>ELLA</span></div>
            <small>Espace Administration</small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Tableau de bord
        </a>

        <div class="nav-section">Contenu</div>
        <a href="{{ route('admin.biography.edit') }}" class="{{ request()->routeIs('admin.biography.*') ? 'active' : '' }}">
            <i class="fas fa-user"></i> Biographie
        </a>
        <a href="{{ route('admin.music.index') }}" class="{{ request()->routeIs('admin.music.*') ? 'active' : '' }}">
            <i class="fas fa-music"></i> Musique
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Galerie
        </a>
        <a href="{{ route('admin.achievements.index') }}" class="{{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
            <i class="fas fa-trophy"></i> Réalisations
        </a>
        <a href="{{ route('admin.social-links.index') }}" class="{{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
            <i class="fas fa-share-alt"></i> Réseaux Sociaux
        </a>

        <div class="nav-section">Réservations</div>
        <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Demandes
            @php $pending = \App\Models\Booking::where('status','pending')->count() @endphp
            @if($pending > 0)
            <span style="margin-left:auto;background:var(--secondary);color:var(--dark);border-radius:20px;padding:1px 8px;font-size:.72rem;font-weight:700">{{ $pending }}</span>
            @endif
        </a>

        <div class="nav-section">Configuration</div>
        <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i> Paramètres
        </a>
    </nav>
    <div class="sidebar-footer">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
        </form>
    </div>
</aside>
<div class="sidebar-overlay"></div>

{{-- MAIN --}}
<div class="main-wrapper">
    <div class="topbar">
        <div style="display:flex;align-items:center;gap:15px">
            <button class="hamburger" id="hamburger-btn"><i class="fas fa-bars"></i></button>
            <div class="topbar-title">@yield('title', 'Tableau de bord')</div>
        </div>
        <div class="topbar-right">
            <span class="user-name"><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</span>
            <a href="{{ route('home') }}" target="_blank" class="view-site"><i class="fas fa-external-link-alt"></i> Voir le site</a>
        </div>
    </div>
    <div class="main-content">
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
<script>
    const adminFlashSuccess = @json(session('success'));
    const adminFlashError = @json(session('error'));
    const adminValidationErrors = @json($errors->any() ? $errors->all() : null);

    if (adminFlashSuccess) {
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            html: adminFlashSuccess,
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    }

    if (adminFlashError) {
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            html: adminFlashError,
            confirmButtonText: 'OK'
        });
    }

    if (adminValidationErrors && adminValidationErrors.length > 0) {
        Swal.fire({
            icon: 'error',
            title: 'Vérifiez le formulaire',
            html: adminValidationErrors.map(err => `<p>${err}</p>`).join(''),
            confirmButtonText: 'OK'
        });
    }

    // Mobile sidebar toggle
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const sidebar = document.querySelector('.sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');

    hamburgerBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('show');
    });

    // Close sidebar when clicking overlay or outside on mobile
    sidebarOverlay?.addEventListener('click', () => {
        sidebar.classList.remove('show');
    });

    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !hamburgerBtn.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    });
</script>
</body>
</html>
