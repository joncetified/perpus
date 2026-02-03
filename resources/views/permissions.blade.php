<div class="content-wrapper">
    <div class="container">
        
        <div class="card-custom">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Manajemen Akses (Dynamic Permissions)</h2>
            </div>
            
            <div style="padding: 24px;">
                
                @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 20px; padding: 15px; background: #d1fae5; color: #065f46; border-radius: 6px;">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/permissions/update" method="POST">
                    @csrf
                    
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead class="table-dark">
                                <tr>
                                    <th>Halaman / Fitur</th>
                                    @foreach($levels as $level)
                                        @php
                                            // Always hide Super Admin
                                            if ($level->nama_level === 'Super Admin') continue;

                                            // Hide Admin column if current user is NOT Super Admin
                                            if ($level->nama_level === 'Admin' && !App\Http\Controllers\MyController::isSuperAdmin()) continue;
                                        @endphp
                                        <th class="text-center">{{ strtoupper($level->nama_level) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $pages = [
                                        'data_master' => 'Akses Data Master (Buku, Peminjaman)',
                                        'data_user'   => 'Akses Data User',
                                        'laporan'     => 'Akses Menu Laporan',
                                        'koleksi'     => 'Akses Koleksi Buku (Member)',
                                        'riwayat'     => 'Akses Riwayat Peminjaman (Member)',
                                    ];
                                @endphp

                                @foreach($pages as $pageKey => $pageLabel)
                                    <tr>
                                        <td style="font-weight: 600;">{{ $pageLabel }}</td>
                                        @foreach($levels as $level)
                                            @php
                                                // Same hiding logic for body cells
                                                if ($level->nama_level === 'Super Admin') continue;
                                                if ($level->nama_level === 'Admin' && !App\Http\Controllers\MyController::isSuperAdmin()) continue;
                                            @endphp

                                            <td class="text-center">
                                                @php
                                                    // Check if permission exists
                                                    $hasAccess = $permissions->where('level_id', $level->id)
                                                                            ->where('page_name', $pageKey)
                                                                            ->where('is_accessible', 1)
                                                                            ->count() > 0;
                                                    
                                                    // No disable logic needed for Admin editing others now
                                                    $disabled = '';
                                                @endphp

                                                <label class="switch">
                                                    <input type="checkbox" name="permissions[{{ $level->id }}][{{ $pageKey }}]" 
                                                        value="1" 
                                                        {{ $hasAccess ? 'checked' : '' }}
                                                        {{ $disabled }}>
                                                    <span class="slider round"></span>
                                                </label>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 24px; text-align: right;">
                        <button type="submit" class="btn-custom btn-primary-custom" style="padding: 10px 24px;">
                            Simpan Perubahan Akses
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<style>
/* Simple Switch CSS */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}
.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}
.slider:before {
  position: absolute;
  content: "";
  height: 16px;
  width: 16px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}
input:checked + .slider {
  background-color: var(--color-primary);
}
input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}
.slider.round {
  border-radius: 34px;
}
.slider.round:before {
  border-radius: 50%;
}
</style>
