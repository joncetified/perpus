<div class="content-wrapper">
    <div class="container">
        <!-- Card Container -->
        <div class="card-custom">

            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Data Buku Dipinjam</h2>

            </div>

            <div style="padding:24px;">

            <!-- TABEL LAPORAN -->
            <div style="display:flex; justify-content: flex-end; margin-bottom: 10px;">
                <button onclick="toggleZoom('tableLaporanContainer')" class="btn-custom btn-secondary-custom" title="Perbesar Tabel">
                    <span style="font-size: 1.2em;">⤢</span> Zoom
                </button>
            </div>
            <div class="table-responsive" id="tableLaporanContainer">
                <table class="table-custom" id="tableLaporan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Estimasi Denda</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-medium">{{ $d->judul }}</td>
                            <td>{{ $d->name }}</td>
                            <td class="tgl-pinjam">{{ $d->tanggal_pinjam }}</td>
                            <td>{{ strtolower($d->status) == 'dikembalikan' ? ($d->tanggal_kembali ?? '-') : '-' }}</td>
                            <td>
                                @php
                                    $estDenda = 0;
                                    $statusLower = strtolower($d->status);

                                    // 1. Calculate Est Denda for Active Loans ('dipinjam')
                                    if($statusLower == 'dipinjam') {
                                        $tglPinjam = strtotime($d->tanggal_pinjam); // e.g. 2024-01-01
                                        $dueDate = strtotime('+7 days', $tglPinjam); // e.g. 2024-01-08
                                        $now = time(); // e.g. 2024-01-10

                                        // If today is past the due date
                                        if($now > $dueDate) {
                                            $startLate = strtotime('+1 day', $dueDate); // e.g. 2024-01-09
                                            // Calculate raw diff
                                            $diffSeconds = $now - $dueDate; 
                                            // Use floor/ceil carefully. Since it's "per day started", ceil is safer or use midnight logic.
                                            // Let's use midnight comparison for accuracy
                                            $dateNow = new DateTime(); 
                                            $dateDue = new DateTime(date('Y-m-d', $dueDate));
                                            
                                            $lateDays = $dateNow->diff($dateDue)->days; // Absolute diff
                                            
                                            // If diff is real (make sure Now > DueDate)
                                            if ($dateNow > $dateDue) {
                                                // Count Holidays
                                                $holidayCount = 0;
                                                if(isset($holidays)) {
                                                    foreach($holidays as $h) {
                                                        $hTime = strtotime($h->date);
                                                        // Check if holiday is within the Late Range [DueDate+1 ... Today]
                                                        if ($hTime >= $startLate && $hTime <= $now) {
                                                            $holidayCount++;
                                                        }
                                                    }
                                                }
                                                $estDenda = max(0, $lateDays - $holidayCount) * 1000;
                                            }
                                        }
                                    } 
                                    // 2. Display Actual Denda for Returned Loans
                                    elseif($statusLower == 'dikembalikan' && $d->denda > 0) {
                                        $estDenda = $d->denda;
                                    }
                                @endphp
                                @if($estDenda > 0)
                                    <span style="color: #ef4444; font-weight: bold;">Rp {{ number_format($estDenda, 0, ',', '.') }}</span>
                                    @if($statusLower == 'dipinjam')
                                        <div style="font-size: 0.7em; color: #6b7280;">(Est. Efektif)</div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @php
                                    $tglPinjam = strtotime($d->tanggal_pinjam);
                                    $dueDate = strtotime('+7 days', $tglPinjam);
                                    $tglKembali = $d->tanggal_kembali ? strtotime($d->tanggal_kembali) : time();
                                    $statusLower = strtolower($d->status);
                                    
                                    $isLate = false;
                                    $lateDays = 0;
                                    if ( ($statusLower == 'dipinjam' && time() > $dueDate) || 
                                         ($statusLower == 'dikembalikan' && $tglKembali > $dueDate) ) {
                                        $isLate = true;
                                        $diff = $tglKembali - $dueDate;
                                        $lateDays = ceil($diff / (60 * 60 * 24));
                                    }
                                @endphp
                                @if($statusLower == 'dipinjam')
                                    <span class="badge-pill badge-danger">SEDANG DIPINJAM</span>
                                    @if($isLate)
                                        <br><small style="color: #ef4444; font-weight: bold;">Telat {{ $lateDays }} Hari</small>
                                    @endif
                                @elseif($statusLower == 'menunggu_persetujuan')
                                    <span class="badge-pill badge-warning" style="background:#f59e0b; color:white;">MENUNGGU PERSETUJUAN</span>
                                @elseif($statusLower == 'dikembalikan')
                                    <span class="badge-pill badge-success">DIKEMBALIKAN</span>
                                    @if($isLate)
                                        <br><small style="color: #ef4444; font-weight: bold;">Telat {{ $lateDays }} Hari</small>
                                    @endif
                                @else
                                    <span class="badge-pill" style="background:#374151; color:white;">{{ strtoupper($d->status) }}</span>
                                @endif
                                
                                @if(isset($d->denda) && $d->denda > 0)
                                    <div style="margin-top: 4px; font-size: 0.8em; color: #ef4444; font-weight: bold;">
                                        Denda: Rp {{ number_format($d->denda, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    @if(strtolower($d->status) == 'menunggu_persetujuan')
                                        <button 
                                            onclick="if(confirm('Setujui peminjaman ini?')) window.location.href='/peminjaman/approve/{{ $d->id }}'"
                                            class="btn-custom btn-success-custom" title="Setujui">
                                            ✓
                                        </button>
                                        <button 
                                            onclick="if(confirm('Tolak peminjaman ini?')) window.location.href='/peminjaman/reject/{{ $d->id }}'"
                                            class="btn-custom btn-danger-custom" title="Tolak">
                                            ✕
                                        </button>
                                    @endif
                                    <!-- Tombol Edit -->
                                    <button 
                                    onclick="confirmOpenEditLoan(this)"
                                    data-id="{{ $d->id }}"
                                    data-book_id="{{ $d->book_id }}"
                                    data-user_id="{{ $d->user_id }}"
                                    data-tanggal_pinjam="{{ $d->tanggal_pinjam }}"
                                    data-tanggal_kembali="{{ $d->tanggal_kembali }}"
                                    data-status="{{ $d->status }}"
                                    class="btn-custom btn-warning-custom">
                                    Edit
                                </button>

                                <!-- Tombol Hapus -->
                                <!-- Tombol Hapus -->
                                <button 
                                   type="button"
                                   class="btn-custom btn-danger-custom"
                                   onclick="confirmDelete('/peminjaman/hapus/{{ $d->id }}', 'Peminjaman: {{ $d->judul }} oleh {{ $d->name }}')">
                                   Hapus
                               </button>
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

<!-- === MODAL PEMINJAMAN === -->
<div id="loanModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="loanModalTitle" class="modal-title">Tambah Peminjaman</h3>
            <button onclick="closeLoanModal()" class="btn-close-modal">&times;</button>
        </div>
        
        <form id="loanModalForm" method="POST" action="">
            @csrf
            <!-- Container ID Hidden -->
            <div id="loanMethodContainer"></div>

            <div class="modal-body">

                <!-- Dropdown Buku -->
                <div class="form-group">
                    <label>Judul Buku</label>
                    <select name="book_id" id="loanBookId" class="form-input" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $b)
                        <option value="{{ $b->id }}" data-stok="{{ $b->stok }}">
                            {{ $b->judul }} (Stok: {{ $b->stok }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown User -->
                <div class="form-group">
                    <label>Peminjam</label>
                    <select name="user_id" id="loanUserId" class="form-input" required>
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label>Tgl Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="loanTglPinjam" class="form-input" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Tgl Kembali</label>
                        <input type="date" name="tanggal_kembali" id="loanTglKembali" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="loanStatus" class="form-input" required>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="kembali">Kembali</option>
                        <option value="menunggu_persetujuan">Menunggu Persetujuan</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

            </div>
            
            <div class="modal-footer">
                <button type="button" onclick="closeLoanModal()" class="btn-custom btn-secondary-custom">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddLoanModal() {
        document.getElementById('loanModalTitle').innerText = 'Tambah Peminjaman';
        document.getElementById('loanModalForm').action = '/peminjaman/store';
        document.getElementById('loanMethodContainer').innerHTML = '';
        
        // Reset inputs
        document.getElementById('loanBookId').value = '';
        document.getElementById('loanUserId').value = '';
        document.getElementById('loanTglPinjam').value = '';
        document.getElementById('loanTglKembali').value = '';
        document.getElementById('loanStatus').value = 'dipinjam';
        handleStatusChange();

        // Manage Stock Availability for New Loan
        const bookSelect = document.getElementById('loanBookId');
        for (let i = 0; i < bookSelect.options.length; i++) {
            let opt = bookSelect.options[i];
            let stok = parseInt(opt.getAttribute('data-stok') || '999');
            
            // Mark as (Habis) if stock < 1, but DO NOT DISABLE 
            // This allows Admins to select it for "Dikembalikan" (Historical) entries.
            // If they try to "Pinjam" it, the Backend will catch it.
            if (opt.value && stok < 1) {
                // opt.disabled = true; // REMOVED for flexibility
                if (!opt.text.includes('(Habis)')) opt.text += ' (Habis)';
            } else {
                opt.disabled = false;
                opt.text = opt.text.replace(' (Habis)', '');
            }
        }

        // Show modal
        const modal = document.getElementById('loanModal');
        modal.style.display = 'flex';
        setTimeout(() => { modal.classList.add('active'); }, 10);
    }

    // Safe Edit Confirmation
    function confirmOpenEditLoan(button) {
        if (typeof confirmEdit === 'function') {
            confirmEdit('Edit data peminjaman ini?', function() {
                openEditLoanModal(button);
            });
        } else {
            // Fallback
            openEditLoanModal(button);
        }
    }

    function openEditLoanModal(button) {
        const id = button.getAttribute('data-id');
        const bookId = button.getAttribute('data-book_id');
        const userId = button.getAttribute('data-user_id');
        const tglPinjam = button.getAttribute('data-tanggal_pinjam');
        const tglKembali = button.getAttribute('data-tanggal_kembali');
        const status = button.getAttribute('data-status');
        // Note: tgl_kembali might act different depending on logic, but usually we just let user edit it or set it via status

        document.getElementById('loanModalTitle').innerText = 'Edit Peminjaman';
        document.getElementById('loanModalForm').action = '/peminjaman/update'; // Route usually requires ID hidden input or param?
        
        // Add Hidden ID input because the route seems to be generic update POST
        document.getElementById('loanMethodContainer').innerHTML = '<input type="hidden" name="id" value="' + id + '">';

        document.getElementById('loanBookId').value = bookId;
        document.getElementById('loanUserId').value = userId;
        document.getElementById('loanTglPinjam').value = tglPinjam;
        document.getElementById('loanTglKembali').value = tglKembali;
        document.getElementById('loanStatus').value = status;
        handleStatusChange();

        // Manage Stock Availability for Edit
        // Allow selection of any book. Backend handles partial logic.
        const bookSelect = document.getElementById('loanBookId');
        for (let i = 0; i < bookSelect.options.length; i++) {
            let opt = bookSelect.options[i];
            let stok = parseInt(opt.getAttribute('data-stok') || '999');
            
            // Just visual Feedback
            if (opt.value && stok < 1) {
                 // opt.disabled = true; // REMOVED to allow Correction/Historical edits
                 if (!opt.text.includes('(Habis)')) opt.text += ' (Habis)';
            } else {
                 opt.disabled = false;
                 opt.text = opt.text.replace(' (Habis)', '');
            }
        }

        const modal = document.getElementById('loanModal');
        modal.style.display = 'flex';
        setTimeout(() => { modal.classList.add('active'); }, 10);
    }

    function closeLoanModal() {
        const modal = document.getElementById('loanModal');
        modal.classList.remove('active');
        setTimeout(() => { modal.style.display = 'none'; }, 300);
    }
    
    // Close on outside click is handled by global or specific? Best to add specific here to be safe
    window.onclick = function(event) {
        const modal = document.getElementById('loanModal');
        if (event.target == modal) {
            closeLoanModal();
        }
    }
    // Handle Status Change to Toggle Tgl Kembali
    function handleStatusChange() {
        const status = document.getElementById('loanStatus').value;
        const tglKembali = document.getElementById('loanTglKembali');
        
        if (status === 'dipinjam' || status === 'menunggu_persetujuan') {
            tglKembali.value = '';
            tglKembali.disabled = true;
            tglKembali.style.backgroundColor = '#e5e7eb';
        } else {
            tglKembali.disabled = false;
            tglKembali.style.backgroundColor = 'white';
        }
    }
    
    document.getElementById('loanStatus').addEventListener('change', handleStatusChange);

    // Initial check (though modal logic handles it)
    document.addEventListener('DOMContentLoaded', function() {
        if(document.getElementById('loanStatus')) {
            handleStatusChange();
        }
    });

</script>