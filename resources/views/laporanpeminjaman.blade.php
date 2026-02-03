<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">
            
            <div class="card-header" style="background-color: #1f2937; border-bottom: 1px solid #374151; padding: 20px;">
                <h2 class="card-title" style="color: white; font-size: 1.5rem; margin: 0;">Laporan Peminjaman</h2>
            </div>

            <div style="padding: 24px;">
                
                <!-- FILTER SECTION -->
                <div style="background-color: #111827; padding: 20px; border-radius: 8px; border: 1px solid #374151; margin-bottom: 24px;">
                    <div style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
                        
                        <!-- Input Dari Tanggal -->
                        <div style="flex: 1; min-width: 150px;">
                            <label style="color: #9ca3af; font-size: 0.875rem; margin-bottom: 5px; display: block;">Dari Tanggal</label>
                            <input type="date" id="filterFrom" class="form-input" style="height: 42px;" value="{{ $from ?? '' }}">
                        </div>

                        <!-- Input Sampai Tanggal -->
                        <div style="flex: 1; min-width: 150px;">
                            <label style="color: #9ca3af; font-size: 0.875rem; margin-bottom: 5px; display: block;">Sampai Tanggal</label>
                            <input type="date" id="filterTo" class="form-input" style="height: 42px;" value="{{ $to ?? '' }}">
                        </div>

                        <!-- Input Status -->
                        <div style="flex: 1; min-width: 150px;">
                            <label style="color: #9ca3af; font-size: 0.875rem; margin-bottom: 5px; display: block;">Status</label>
                            <select id="filterStatus" class="form-input" style="height: 42px;">
                                <option value="">Semua Status</option>
                                <option value="Dipinjam" {{ ($status ?? '') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="Dikembalikan" {{ ($status ?? '') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            </select>
                        </div>

                        <!-- Tombol Filter Server Side -->
                        <div style="display: flex; gap: 10px;">
                            <button onclick="applyServerFilter()" class="btn-custom btn-primary-custom" style="height: 42px; padding: 0 25px;">
                                Terapkan
                            </button>
                            <button onclick="window.location.href='/laporanpeminjaman'" class="btn-custom btn-secondary-custom" style="height: 42px;">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- AUTOMATED SUMMARY REPORTING -->
                <div style="background-color: #f3f4f6; border-left: 5px solid #6366f1; padding: 20px; border-radius: 4px; margin-bottom: 24px; display: flex; gap: 24px; flex-wrap: wrap;">
                    
                    <!-- 1. Revenue Stats -->
                    <div style="flex: 1; min-width: 250px;">
                        <h4 style="margin: 0 0 10px 0; color: #4b5563; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Pendapatan Denda</h4>
                        <div style="display: flex; align-items: baseline; gap: 8px;">
                            <span style="font-size: 2.5rem; font-weight: 800; color: #111827;">
                                Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                            </span>
                            @if(($status ?? '') == 'Dikembalikan')
                                <span style="font-size: 0.8rem; color: #059669; font-weight: bold;">(Tervalidasi)</span>
                            @else
                                <span style="font-size: 0.8rem; color: #6b7280;">(Est. + Actual)</span>
                            @endif
                        </div>
                        <p style="margin: 5px 0 0 0; font-size: 0.85rem; color: #6b7280;">
                            Akumulasi denda dari {{ $laporan->count() }} transaksi yang ditampilkan.
                        </p>
                    </div>

                    <!-- 2. Top Borrowers -->
                    <div style="flex: 1; min-width: 300px; border-left: 1px solid #d1d5db; padding-left: 24px;">
                        <h4 style="margin: 0 0 15px 0; color: #4b5563; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">
                           🏆 Top 5 Peminjam Teraktif
                        </h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @if(isset($topBorrowers) && count($topBorrowers) > 0)
                                @foreach($topBorrowers as $idx => $user)
                                    <li style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.95rem;">
                                        <span style="color: #374151;">
                                            <span style="font-weight: bold; color: #6366f1; width: 20px; display: inline-block;">#{{ $idx+1 }}</span> 
                                            {{ $user->name }}
                                        </span>
                                        <span style="font-weight: bold; color: #111827;">{{ $user->total }} Buku</span>
                                    </li>
                                @endforeach
                            @else
                                <li style="color: #9ca3af; font-style: italic;">Belum ada data peminjaman.</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- SUMMARY STATS TILES -->
                <div style="display: flex; gap: 20px; margin-bottom: 24px; flex-wrap: wrap;">
                    @php
                        $countTotal = $laporan->count();
                        $countPinjam = $laporan->filter(fn($i) => strtolower($i->status) == 'dipinjam')->count();
                        $countKembali = $laporan->filter(fn($i) => strtolower($i->status) == 'dikembalikan')->count();
                    @endphp
                    
                    <div style="flex: 1; min-width: 200px; background-color: #3b82f6; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                        <h3 style="margin: 0; font-size: 1rem; font-weight: 500;">Total Transaksi</h3>
                        <p style="margin: 10px 0 0; font-size: 2rem; font-weight: bold;">{{ $countTotal }}</p>
                    </div>
                    
                    <div style="flex: 1; min-width: 200px; background-color: #ef4444; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                        <h3 style="margin: 0; font-size: 1rem; font-weight: 500;">Sedang Dipinjam</h3>
                        <p style="margin: 10px 0 0; font-size: 2rem; font-weight: bold;">{{ $countPinjam }}</p>
                    </div>

                    <div style="flex: 1; min-width: 200px; background-color: #10b981; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                        <h3 style="margin: 0; font-size: 1rem; font-weight: 500;">Dikembalikan</h3>
                        <p style="margin: 10px 0 0; font-size: 2rem; font-weight: bold;">{{ $countKembali }}</p>
                    </div>
                </div>

                <!-- EXPORT BUTTONS -->
                <div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                    @php
                        $query = http_build_query(['from' => $from ?? '', 'to' => $to ?? '', 'status' => $status ?? '']);
                    @endphp
                    <a href="{{ url('/laporanpeminjaman/print') }}?{{ $query }}" id="btnPrint" target="_blank" 
                       class="btn-custom" style="background-color: #4b5563; color: white;">
                       Print List
                    </a>
                    <a href="{{ url('/laporanpeminjaman/print') }}?{{ $query }}&summary=true" id="btnPrintSummary" target="_blank" 
                       class="btn-custom" style="background-color: #6366f1; color: white;">
                       Print Summary (Bookkeeping)
                    </a>
                    <a href="{{ url('/laporanpeminjaman/pdf') }}?{{ $query }}" id="btnPdf" 
                       class="btn-custom btn-danger-custom">
                       Export PDF
                    </a>
                    <a href="{{ url('/laporanpeminjaman/excel') }}?{{ $query }}" id="btnExcel" 
                       class="btn-custom" style="background-color: #10b981; color: white;">
                       Export Excel
                    </a>
                </div>

                <script>
                    function applyServerFilter() {
                        var from = document.getElementById('filterFrom').value;
                        var to = document.getElementById('filterTo').value;
                        var status = document.getElementById('filterStatus').value;
                        window.location.href = '?from=' + from + '&to=' + to + '&status=' + status;
                    }
                </script>

                <!-- TABEL LAPORAN -->
                <div class="table-responsive">
                    <table class="table-custom" id="tableLaporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporan as $l)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $l->nama_peminjam }}</td>
                                    <td class="font-medium" style="color: #60a5fa;">{{ $l->judul_buku }}</td>
                                    <td>{{ $l->kategori ?? '-' }}</td>
                                    <td class="tgl-pinjam">{{ $l->tanggal_pinjam }}</td>
                                    <td>{{ strtolower($l->status) == 'dikembalikan' ? ($l->tanggal_kembali ?? '-') : '-' }}</td>
                                    <td>
                                        @php
                                            $tglPinjam = strtotime($l->tanggal_pinjam);
                                            $dueDate = strtotime('+7 days', $tglPinjam);
                                            $tglKembali = $l->tanggal_kembali ? strtotime($l->tanggal_kembali) : time();
                                            $statusLower = strtolower($l->status);
                                            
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
                                            <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 4px;">
                                                <span style="padding: 5px 10px; border-radius: 99px; font-size: 11px; font-weight: bold; background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #ef4444; width: fit-content; display: inline-block;">
                                                    SEDANG DIPINJAM
                                                </span>
                                                @if($isLate)
                                                    <span style="font-size: 11px; color: #ef4444; font-weight: bold;">
                                                        Telat {{ $lateDays }} Hari
                                                    </span>
                                                @endif
                                            </div>
                                        @elseif($statusLower == 'dikembalikan')
                                            <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 4px; vertical-align: middle;">
                                                <span style="padding: 5px 10px; border-radius: 99px; font-size: 11px; font-weight: bold; background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid #10b981; width: fit-content; display: inline-block;">
                                                    DIKEMBALIKAN
                                                </span>
                                                @if($isLate)
                                                    <span style="font-size: 11px; color: #ef4444; font-weight: bold;">
                                                        Telat {{ $lateDays }} Hari
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span style="padding: 5px 10px; border-radius: 99px; font-size: 11px; background: #374151; color: white; display: inline-block;">
                                                {{ $l->status }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- Pesan jika data kosong setelah difilter -->
                    <div id="noDataMessage" style="display: none; text-align: center; padding: 40px; color: #9ca3af;">
                        <p style="font-size: 1.1rem;">Tidak ada data pada rentang tanggal tersebut.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>