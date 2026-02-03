@php
    // Ambil ID user dari session
    $userId = session('id');
    
    // Cari data user untuk dapatkan level_id nya
    $user = DB::table('users')->where('id', $userId)->first();
    
    // Ambil level_id (Kalau user tidak ketemu, set 0)
    $level = $user ? $user->level_id : 0;
    
    // Get Role Name for display
    $roleName = DB::table('levels')->where('id', $level)->value('nama_level') ?? 'User';
@endphp

<div class="sidebar">
    <!-- User Profile Summary -->
    <div class="user-profile-summary">
        <div class="user-avatar">
            {{ strtoupper(substr(session('name'), 0, 1)) }}
        </div>
        <div class="user-info">
            <div class="user-name">{{ session('name') }}</div>
            <div class="user-role">{{ ucfirst($roleName) }}</div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        
        <div class="nav-label">Menu</div>

        <a href="/home" class="nav-item {{ Request::is('home') ? 'active' : '' }}">
            <span class="nav-icon">
               <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            </span>
            Dashboard
        </a>

        @if(App\Http\Controllers\MyController::checkAccess('data_master'))
            <div class="nav-item-group">
                <div class="nav-group-label">Data Master</div>
                <a href="/databuku" class="nav-item {{ Request::is('databuku*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </span>
                    Data Buku
                </a>
                <a href="/koleksipribadi" class="nav-item {{ Request::is('koleksipribadi*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </span>
                    Koleksi Pribadi
                </a>
                <a href="/datamasuk" class="nav-item {{ Request::is('datamasuk*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    </span>
                    Buku Masuk
                </a>
                <a href="/peminjaman" class="nav-item {{ Request::is('peminjaman*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </span>
                    Peminjaman
                </a>
                <a href="/datakategori" class="nav-item {{ Request::is('datakategori*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    </span>
                    Data Kategori
                </a>
                <a href="/holidays" class="nav-item {{ Request::is('holidays*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </span>
                    Atur Hari Libur
                </a>
            </div>
        @endif

        @if(App\Http\Controllers\MyController::checkAccess('data_user'))
            <a href="/datauser" class="nav-item {{ Request::is('datauser*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </span>
                Data User
            </a>
        @endif

        @if(App\Http\Controllers\MyController::checkAccess('laporan'))
            <div class="nav-item-group">
                <div class="nav-group-label">Laporan</div>
                 <a href="/laporan/grafik" class="nav-item {{ Request::is('laporan/grafik') ? 'active' : '' }}">
                    <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg></span>
                    Laporan Grafik
                </a>
                 <a href="/laporanpeminjaman" class="nav-item {{ Request::is('laporanpeminjaman') ? 'active' : '' }}">
                    <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></span>
                    Lap. Peminjaman
                </a>
                <a href="/laporanmasuk" class="nav-item {{ Request::is('laporanmasuk') ? 'active' : '' }}">
                    <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></span>
                    Lap. Buku Masuk
                </a>
            </div>
        @endif

        @if(App\Http\Controllers\MyController::checkAccess('koleksi') || App\Http\Controllers\MyController::checkAccess('riwayat'))
            <div class="nav-label">Anggota</div>
             @if(App\Http\Controllers\MyController::checkAccess('koleksi'))
                <a href="/koleksi" class="nav-item {{ Request::is('koleksi') ? 'active' : '' }}">
                   <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg></span>
                    Koleksi Buku
                </a>
            @endif
            @if(App\Http\Controllers\MyController::checkAccess('riwayat'))
                <a href="/riwayat" class="nav-item {{ Request::is('riwayat') ? 'active' : '' }}">
                    <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>
                    Riwayat Peminjaman
                </a>
            @endif
        @endif

        
        <div class="nav-label">Settings</div>
        
        <a href="/profile" class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
             <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
            My Profile
        </a>

        @if(App\Http\Controllers\MyController::isSuperAdmin() || App\Http\Controllers\MyController::isAdmin())
            <a href="/permissions" class="nav-item {{ Request::is('permissions') ? 'active' : '' }}">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg></span>
                Hak Akses
            </a>
        @endif

        @if(App\Http\Controllers\MyController::isSuperAdmin())
            <a href="/activity-logs" class="nav-item {{ Request::is('activity-logs') ? 'active' : '' }}">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>
                Activity Logs
            </a>
        @endif
        
        @if(App\Http\Controllers\MyController::checkAccess('settings') || App\Http\Controllers\MyController::isAdmin() || App\Http\Controllers\MyController::isSuperAdmin())
            <a href="/settings" class="nav-item {{ Request::is('settings') ? 'active' : '' }}">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></span>
                Website Settings
            </a>
        @endif
        
         @if(App\Http\Controllers\MyController::isSuperAdmin())
             <a href="/trash" class="nav-item" style="color: #fda4af;">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></span>
                Trash Bin
            </a>
        @endif
    </nav>
    
    <div class="sidebar-footer">
        <a href="/logout" class="btn-logout-sidebar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Logout
        </a>
    </div>
</div>

<!-- Mobile Toggle (Keep outside sidebar) -->
<button id="mobile-toggle" class="mobile-toggle-btn">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
</button>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="sidebar-overlay"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('mobile-toggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        if(toggleBtn) {
            toggleBtn.addEventListener('click', toggleSidebar);
        }
        
        if(overlay) {
            overlay.addEventListener('click', toggleSidebar);
        }
    });
</script>