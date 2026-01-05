<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
      @yield('meta_header')
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Magang</title>
  <link rel="shortcut icon" type="image/png" href="{{url('flexy/images/logos/favicon.png')}}" />
  <link rel="shortcut icon" type="image/png" href="{{url('flexy/images/logos/favicon.png')}}" />
  <link rel="stylesheet" href="{{url('flexy/css/styles.min.css')}}" />
  <link rel="stylesheet" href="{{url('flexy/css/styles.min.css')}}" />
  <link rel="stylesheet" href="{{url('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
  <link rel="stylesheet" href="{{url('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
  <link rel="stylesheet" href="{{url('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}" />
  @yield('page_style')
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">       
    </div>
    <div class="d-lg-flex align-items-center gap-2">    
    </div>

    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll--> 
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="#" class="text-nowrap logo-img">
            <h3>Magang</h3>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            @can('only.mahasiswa')
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Mahasiswa</span>
            </li>
            <li class="sidebar-item {{ request()->is('dashboard*') ? 'active' : ''}}">
              <a class="sidebar-link" href="/dashboard" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="/logbook" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Activity</span>
                </div>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="/presensi" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-file-text"></i>
                  </span>
                  <span class="hide-menu">Presensi</span>
                </div>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="{{url('profile', Auth::user()->nim)}}" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-user-circle"></i>
                  </span>
                  <span class="hide-menu">Profile</span>
                </div>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="{{url('nilai', Auth::user()->nim)}}" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-clipboard"></i>
                  </span>
                  <span class="hide-menu">Nilai</span>
                </div>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="{{ url('tugasku') }}" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-clipboard"></i>
                  </span>
                  <span class="hide-menu">Daftar Tugas</span>
                </div>
              </a>
            </li>
            @endcan
            @can('only.supervisor')
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Supervisor</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/spv-presensi-mhs" aria-expanded="false">
                <i class="ti ti-file-text"></i>
                <span class="hide-menu">Presensi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/spv-logbook-mhs" aria-expanded="false">
                <i class="ti ti-aperture"></i>
                <span class="hide-menu">Logbook</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/spv-mhs-bimbingan" aria-expanded="false">
                <i class="ti ti-user-circle"></i>
                <span class="hide-menu">Mahasiswa Bimbingan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/spv-nilai" aria-expanded="false">
                <i class="ti ti-clipboard"></i>
                <span class="hide-menu">Nilai Mahasiswa</span>
              </a>
            </li>
           <li class="sidebar-item">
              <a class="sidebar-link" href="/tugas" aria-expanded="false">
                <i class="ti ti-book"></i>
                <span class="hide-menu">Tugas Mahasiswa</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('rekap.magang') }}" aria-expanded="false">
                <i class="ti ti-book"></i>
                <span class="hide-menu">Rekap Magang</span>
             </a>
            </li>
            <li>
              <span class="sidebar-divider lg"></span>
            </li>
            @endcan
            @can('only.superadmin')
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Administrator</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/presensi-mhs" aria-expanded="false">
                <i class="ti ti ti-aperture"></i>
                <span class="hide-menu">Presensi Mahasiswa</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/logbook-mhs" aria-expanded="false">
                <i class="ti ti-file-text"></i>
                <span class="hide-menu">Logbook Mahasiswa</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/fakultas" aria-expanded="false">
                <i class="ti ti-server"></i>
                <span class="hide-menu">Data Fakultas</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/prodi" aria-expanded="false">
                <i class="ti ti-server"></i>
                <span class="hide-menu">Data Prodi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/mahasiswa" aria-expanded="false">
                <i class="ti ti-server"></i>
                <span class="hide-menu">Data Mahasiswa</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/pegawai" aria-expanded="false">
                <i class="ti ti-user-circle"></i>
                <span class="hide-menu">Supervisor</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="/komponen" aria-expanded="false">
                <i class="ti ti-clipboard"></i>
                <span class="hide-menu">Komponen Penilaian</span>
              </a>
            </li>
            
            @endcan
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <header class="app-header">
  <nav class="navbar navbar-expand-lg navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item d-block d-xl-none">
        <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
          <i class="ti ti-menu-2"></i>
        </a>
      </li>
    </ul>
    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
      <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">

        <!-- Foto Profil -->
        <li class="nav-item d-flex align-items-center me-2">
          <img src="{{ url('flexy/images/profile/user-1.jpg') }}" alt="User" width="35" height="35" class="rounded-circle">
          <div class="ms-2">
            <span class="d-block fw-bold">{{ Auth::user()->name }}</span>
            <small class="text-muted">{{ Auth::user()->role }}</small>
          </div>
        </li>

        <!-- Tombol Logout -->
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
              <i class="ti ti-logout me-1"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </nav>
</header>

  
        </div>
    </div>
</div>
