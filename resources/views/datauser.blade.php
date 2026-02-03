<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">

            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Data Pengguna</h2>

            </div>
            <div style="padding:24px;">
                <div class="table-responsive">
                    <table class="table-custom" id="tableLaporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Jenis Kelamin</th>
                                <th>Level</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead> 
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-medium">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @if($u->jenis_kelamin == 'Laki-laki')
                                    <span class="badge-pill" style="background:#dbeafe; color:#1e40af;">Laki-laki</span>
                                @elseif($u->jenis_kelamin == 'Perempuan')
                                    <span class="badge-pill" style="background:#fce7f3; color:#db2777;">Perempuan</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge-pill" style="background:#374151; color:#e5e7eb; border:1px solid #4b5563;">{{ $u->nama_level ?? 'User' }}</span>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    @php
                                        // Logic: Hide buttons if target user is Super Admin AND current logged in user is NOT Super Admin
                                        $isTargetSuperAdmin = ($u->nama_level === 'Super Admin');
                                        $isCurrentSuperAdmin = App\Http\Controllers\MyController::isSuperAdmin();
                                        $isSelf = ($u->id == session('id'));
                                    @endphp

                                    @if($isSelf)
                                        <span class="badge-pill" style="background:#10b981; color:white;">It's You</span>
                                    @elseif($isTargetSuperAdmin && !$isCurrentSuperAdmin)
                                        <span class="text-muted" style="font-size: 0.9rem; font-style: italic;">Protected</span>
                                    @else
                                        <button 
                                            type="button"
                                            class="btn-custom btn-warning-custom"
                                            onclick="confirmOpenEditUser(this)"
                                            id="editBtn-{{ $u->id }}"
                                            data-id="{{ $u->id }}"
                                            data-name="{{ $u->name }}"
                                            data-email="{{ $u->email }}"
                                            data-jenis_kelamin="{{ $u->jenis_kelamin }}"
                                            data-level_id="{{ $u->level_id }}">
                                            Edit
                                        </button>

                                        <button 
                                           type="button"
                                           class="btn-custom btn-info-custom"
                                           onclick="confirmReset('/user/reset/{{ $u->id }}', '{{ $u->name }}')">
                                           Reset
                                       </button>

                                       <button 
                                           type="button"
                                           class="btn-custom btn-danger-custom"
                                           onclick="confirmDelete('/user/delete/{{ $u->id }}', 'User: {{ $u->name }}')">
                                           Hapus
                                       </button>
                                    @endif

                               </div>
                       </td>
                   </tr>
                   @endforeach
               </tbody>
           </table>

           <div id="noDataMessage" class="no-data-message">
               <p style="font-size: 1.1rem;">Tidak ada data pada rentang tanggal tersebut.</p>
           </div>
       </div>
   </div>
</div>
</div>

<!-- === MODAL DATA USER (WAJIB ADA DI VIEW) === -->
<div id="userModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="userModalTitle" class="modal-title">Edit User</h3>
            <button onclick="closeUserModal()" class="btn-close-modal">&times;</button>
        </div>
        
        <form id="userModalForm" method="POST" action="">
            @csrf
            <div id="userMethodContainer"></div>

            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" id="userName" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="userEmail" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="userJenisKelamin" class="form-input">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="userPassword" class="form-input" placeholder="******">
                    <small id="passwordHint" style="color: #9ca3af; display: none; margin-top: 5px;">*Kosongkan jika tidak ingin ganti password</small>
                </div>

                <div class="form-group">
                    <label>Level Akses</label>
                    <select name="level_id" id="userLevel" class="form-input" required>
                        <option value="">-- Pilih Level --</option>
                        @foreach($levels as $l)
                            @if(in_array($l->nama_level, ['Super Admin', 'Admin'])) @continue @endif
                            <option value="{{ $l->id }}">{{ $l->nama_level }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" onclick="closeUserModal()" class="btn-custom btn-secondary-custom">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Simpan</button>
            </div>
        </form>
    </div>
</div>

</div>

<script>
    // Safe Edit Confirmation for User
    function confirmOpenEditUser(button) {
        if (typeof confirmEdit === 'function') {
            const name = button.getAttribute('data-name');
            confirmEdit(`Edit user ${name}?`, function() {
                // Call global function from js.js
                if (typeof openEditUserModal === 'function') {
                    openEditUserModal(button);
                } else {
                    console.error('openEditUserModal not found');
                }
            });
        } else {
            // Fallback
            if (typeof openEditUserModal === 'function') {
                openEditUserModal(button);
            }
        }
    }
</script>
