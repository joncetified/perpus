<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Riwayat Peminjaman</h2>
            </div>
            
            <!-- Stats Row -->
            <div style="padding: 24px 24px 0 24px;">
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    @php
                        $totalPinjam = count($riwayat);
                        $sedangPinjam = $riwayat->where('status', 'dipinjam')->count();
                        $menunggu = $riwayat->where('status', 'menunggu_persetujuan')->count();
                        $dikembalikan = $riwayat->where('status', 'dikembalikan')->count();
                    @endphp

                    <div style="flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Total Transaksi</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #1f2937; margin-top: 4px;">{{ $totalPinjam }}</div>
                    </div>

                    <div style="flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.875rem; color: #ef4444; font-weight: 500;">Sedang Dipinjam</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #ef4444; margin-top: 4px;">{{ $sedangPinjam }}</div>
                    </div>

                    <div style="flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                         <div style="font-size: 0.875rem; color: #f59e0b; font-weight: 500;">Menunggu Persetujuan</div>
                         <div style="font-size: 1.5rem; font-weight: 700; color: #f59e0b; margin-top: 4px;">{{ $menunggu }}</div>
                    </div>

                    <div style="flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.875rem; color: #10b981; font-weight: 500;">Dikembalikan</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #10b981; margin-top: 4px;">{{ $dikembalikan }}</div>
                    </div>
                </div>
            </div>
                <div class="table-responsive">
                    <table class="table-custom" id="tableLaporan">
                        <thead>  
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $r)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $r->judul }}</td>
                                    <td class="tgl-pinjam">{{ $r->tanggal_pinjam }}</td>
                                    <td>{{ strtolower($r->status) == 'dikembalikan' ? ($r->tanggal_kembali ?? '-') : '-' }}</td>
                                    <td>
                                        <div style="margin-top:5px;">
                                        @php
                                            $tglPinjam = strtotime($r->tanggal_pinjam);
                                            $dueDate = strtotime('+7 days', $tglPinjam);
                                            $tglKembali = $r->tanggal_kembali ? strtotime($r->tanggal_kembali) : time();
                                            $statusLower = strtolower($r->status);
                                            $now = time();
                                            
                                            // Calculate Lateness (Days)
                                            $lateDays = 0;
                                            $isLate = false;
                                            
                                            // Determine Effective "End Date" for calculation
                                            $endDateCalc = ($statusLower == 'dikembalikan') ? $tglKembali : $now;
                                            
                                            if ($endDateCalc > $dueDate) {
                                                // It *might* be late, but let's check exact days diff
                                                $dateEnd = new DateTime(date('Y-m-d', $endDateCalc));
                                                $dateDue = new DateTime(date('Y-m-d', $dueDate));
                                                
                                                if ($dateEnd > $dateDue) {
                                                     $isLate = true;
                                                     $lateDays = $dateEnd->diff($dateDue)->days;
                                                }
                                            }

                                            // Calculate Fine Estimate
                                            $estDenda = 0;
                                            if ($statusLower == 'dipinjam' && $isLate) {
                                                // Start counting from Day 8 (Due Date + 1)
                                                // $dueDate is Timestamp of Day 7.
                                                // lateDays is diff between now and Day 7.
                                                
                                                // Clean approach matching Controller:
                                                $effLateDays = 0;
                                                // Iterate from DueDate + 1 day until Now
                                                $currentTs = strtotime('+1 day', $dueDate);
                                                $endTs = $now;

                                                while ($currentTs <= $endTs) {
                                                    $isSun = (date('N', $currentTs) == 7); // 7 = Sunday
                                                    $isHol = false;
                                                    
                                                    // Check holiday
                                                    if (isset($holidays)) {
                                                        $ymd = date('Y-m-d', $currentTs);
                                                        foreach($holidays as $h) {
                                                            if ($h->date == $ymd) {
                                                                $isHol = true;
                                                                break;
                                                            }
                                                        }
                                                    }
                                                    
                                                    if (!$isSun && !$isHol) {
                                                        $effLateDays++;
                                                    }
                                                    
                                                    $currentTs = strtotime('+1 day', $currentTs);
                                                }
                                                
                                                $estDenda = $effLateDays * 1000;
                                            } elseif ($statusLower == 'dikembalikan' && $r->denda > 0) {
                                                $estDenda = $r->denda;
                                            }
                                        @endphp

                                        @if($statusLower == 'dipinjam')
                                            <span class="badge-pill badge-danger">SEDANG DIPINJAM</span>
                                            @if($isLate)
                                                <br><small style="color: #ef4444; font-weight: bold;">Telat {{ $lateDays }} Hari</small>
                                            @endif
                                        @elseif($statusLower == 'menunggu_persetujuan')
                                            <span class="badge-pill badge-warning" style="background:#f59e0b; color:white;">MENUNGGU PERSETUJUAN</span>
                                        @elseif($statusLower == 'ditolak')
                                            <span class="badge-pill badge-danger">DITOLAK</span>
                                        @else
                                            <span class="badge-pill badge-success">DIKEMBALIKAN</span>
                                            @if($r->denda > 0)
                                                <br><small style="color: #ef4444; font-weight: bold;">Terlambat (Denda)</small>
                                            @endif
                                        @endif
                                        
                                        @if($estDenda > 0)
                                            <div style="margin-top: 4px; font-size: 0.8em; color: #ef4444; font-weight: bold;">
                                                Denda: Rp {{ number_format($estDenda, 0, ',', '.') }}
                                                @if($statusLower == 'dipinjam')
                                                    <span style="color: #6b7280; font-weight: normal;">(Est.)</span>
                                                @endif
                                            </div>
                                        @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($r->status == 'dipinjam')
                                            <div style="display: flex; gap: 5px;">
                                                <button type="button" 
                                                    class="btn btn-sm btn-primary-custom" 
                                                    onclick="openReturnModal('{{ url('/kembalikan_buku_anggota/'.$r->id) }}')">
                                                    Kembalikan
                                                </button>

                                                @if(!$isLate && ($r->perpanjangan ?? 0) < 1)
                                                    <a href="{{ url('/peminjaman/perpanjang/'.$r->id) }}" 
                                                       class="btn btn-sm btn-info-custom" 
                                                       style="background-color: #3b82f6; color: white;"
                                                       onclick="return confirm('Perpanjang buku selama 7 hari? (Hanya bisa 1x)');">
                                                        Perpanjang
                                                    </a>
                                                @endif
                                            </div>
                                        @elseif($r->status == 'menunggu_persetujuan')
                                            <a href="{{ url('/peminjaman/batal/'.$r->id) }}" 
                                               class="btn btn-sm btn-danger-custom"
                                               onclick="return confirm('Batalkan permintaan peminjaman ini?');">
                                                Batalkan
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada riwayat peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div id="noDataMessage" class="no-data-message">
                        <p style="font-size: 1.1rem;">Tidak ada data pada rentang tanggal tersebut.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Pengembalian -->
<div id="returnModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Konfirmasi Pengembalian</h3>
            <button onclick="closeReturnModal()" class="btn-close-modal">&times;</button>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closeReturnModal()" class="btn-custom btn-secondary-custom">Batal</button>
            <a id="confirmReturnBtn" href="#" class="btn-custom btn-primary-custom">Ya, Kembalikan</a>
        </div>
    </div>
</div>

<script>
    function openReturnModal(url) {
        var modal = document.getElementById('returnModal');
        var btn = document.getElementById('confirmReturnBtn');
        btn.setAttribute('href', url);
        modal.style.display = 'flex';
        // Force reflow/repaint if needed, typically flex handles centering
    }

    function closeReturnModal() {
        document.getElementById('returnModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        var modal = document.getElementById('returnModal');
        if (event.target == modal) {
            closeReturnModal();
        }
    }
</script>
