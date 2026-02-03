<div class="content-wrapper">
    <div class="container">
        
        <!-- Welcome Hero -->
        <div class="card-custom" style="text-align:center; padding:40px; margin-bottom: 24px;">
            <h1 style="color:var(--color-primary); margin-bottom:10px;">Selamat Datang, {{ Session::get('name') }}!</h1>
                Anda login sebagai 
                @php
                    $badgeClass = 'badge-success'; // Default
                    $lname = strtolower($roleName);
                    
                    if($lname == 'admin') $badgeClass = 'badge-danger';
                    elseif($lname == 'petugas') $badgeClass = 'badge-warning'; // logic simplified due to missing css classes, inline below
                    elseif($lname == 'super admin') $badgeClass = 'badge-danger';
                @endphp

                @if($lname == 'super admin')
                     <span class="badge-pill" style="background:#dc2626; color:white; border:1px solid #b91c1c; font-weight:bold; letter-spacing:1px;">SUPER ADMIN</span>
                @elseif($lname == 'admin')
                     <span class="badge-pill badge-danger">ADMIN</span>
                @elseif($lname == 'petugas')
                     <span class="badge-pill" style="background:#f59e0b;color:#0f172a;border:1px solid #d97706;">PETUGAS</span>
                @elseif($lname == 'manager')
                     <span class="badge-pill" style="background:#10b981;color:white;border:1px solid #059669;">MANAGER</span>
                @else
                     <span class="badge-pill" style="background:#6b7280;color:#ffffff;border:1px solid #4b5563;">{{ strtoupper($roleName) }}</span>
                @endif
            </p>
        </div>

        <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
            
            <!-- Card 1: Buku -->
            <div class="card-custom" style="padding: 24px; display:flex; align-items:center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: rgba(37,99,235,0.1); border-radius: 50%; display:flex; align-items:center; justify-content:center; color: var(--color-primary);">
                    <svg style="width:30px;height:30px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h3 style="margin:0; font-size: 2rem; font-weight:700; color:var(--text-primary);">{{ $totalBooks }}</h3>
                    <span style="color:var(--text-muted); font-size:0.9rem;">Total Buku</span>
                </div>
            </div>

            <!-- Card 2: Peminjaman Aktif -->
            <div class="card-custom" style="padding: 24px; display:flex; align-items:center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: rgba(16,185,129,0.1); border-radius: 50%; display:flex; align-items:center; justify-content:center; color: var(--color-success);">
                    <svg style="width:30px;height:30px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <div>
                    <h3 style="margin:0; font-size: 2rem; font-weight:700; color:var(--text-primary);">{{ $activeLoans }}</h3>
                    <span style="color:var(--text-muted); font-size:0.9rem;">Sedang Dipinjam</span>
                </div>
            </div>

            <!-- Card 3: Pending Requests (Admin/Petugas Only) -->
            @if(App\Http\Controllers\MyController::isAdmin() || App\Http\Controllers\MyController::isSuperAdmin() || strtolower($roleName) == 'petugas')
            <a href="/peminjaman" class="card-custom" style="padding: 24px; display:flex; align-items:center; gap: 20px; text-decoration:none; transition: transform 0.2s;">
                <div style="width: 60px; height: 60px; background: rgba(245,158,11,0.1); border-radius: 50%; display:flex; align-items:center; justify-content:center; color: #f59e0b;">
                    <svg style="width:30px;height:30px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 style="margin:0; font-size: 2rem; font-weight:700; color:var(--text-primary);">{{ $countPending }}</h3>
                    <span style="color:var(--text-muted); font-size:0.9rem;">Menunggu Persetujuan</span>
                </div>
            </a>
            @endif

            <!-- Card 4: Total Users (All) -->
            @if(App\Http\Controllers\MyController::isAdmin() || App\Http\Controllers\MyController::isSuperAdmin())
            <div class="card-custom" style="padding: 24px; display:flex; align-items:center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: rgba(99,102,241,0.1); border-radius: 50%; display:flex; align-items:center; justify-content:center; color: #6366f1;">
                    <svg style="width:30px;height:30px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <h3 style="margin:0; font-size: 2rem; font-weight:700; color:var(--text-primary);">{{ $totalUsers }}</h3>
                    <span style="color:var(--text-muted); font-size:0.9rem;">Total Pengguna</span>
                </div>
            </div>
            @endif

        </div>

        @if(App\Http\Controllers\MyController::isAdmin() || App\Http\Controllers\MyController::isSuperAdmin())
        <!-- Detailed User Stats -->
        <h3 style="margin-top: 40px; margin-bottom: 20px; color: var(--text-primary);">Rincian Pengguna</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
            
            <!-- Super Admin -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #dc2626;">{{ $countSuperAdmin }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Super Admin</div>
            </div>

            <!-- Admin -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #ef4444;">{{ $countAdmin }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Admin</div>
            </div>

            <!-- Manager -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #10b981;">{{ $countManager }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Manager</div>
            </div>
            
            <!-- Petugas -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #f59e0b;">{{ $countPetugas }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Petugas</div>
            </div>

            <!-- Anggota -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #3b82f6;">{{ $countAnggota }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Anggota</div>
            </div>

            <!-- Tamu -->
            <div class="card-custom" style="padding: 20px; text-align:center;">
                <div style="font-size: 1.5rem; font-weight:bold; color: #6b7280;">{{ $countTamu }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">Tamu</div>
            </div>

        </div>
        @endif

        </div>

    </div>
</div>
