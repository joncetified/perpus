<div class="content-wrapper">
    <div class="container">
        
        <!-- DASHBOARD HEADER & STATS -->
        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-12">
                @if(isset($isRestricted) && $isRestricted)
                    <div class="alert alert-danger" style="border-left: 5px solid #ef4444; background-color: #fef2f2; color: #991b1b; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center;">
                        <svg style="width: 24px; height: 24px; margin-right: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div>
                            <strong style="font-size: 16px;">AKUN DIBATASI</strong><br>
                            Anda memiliki {{ $overdueItems ?? 0 }} buku yang terlambat dikembalikan. Mohon segera kembalikan buku untuk dapat meminjam kembali. Denda mungkin berlaku.
                        </div>
                    </div>
                @else
                    <div class="alert alert-success" style="border-left: 5px solid #10b981; background-color: #ecfdf5; color: #065f46; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center;">
                         <svg style="width: 24px; height: 24px; margin-right: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <strong style="font-size: 16px;">STATUS AKUN: AKTIF</strong><br>
                            Anda dapat meminjam buku. Jangan lupa kembalikan tepat waktu!
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row" style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 30px;">
            <!-- Active Loans Card -->
            <div style="flex: 1; min-width: 250px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border-top: 4px solid #3b82f6;">
                <div style="color: #6b7280; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Sedang Dipinjam</div>
                <div style="font-size: 2.25rem; font-weight: 700; color: #111827; margin-top: 5px;">{{ $activeLoansCount ?? 0 }}</div>
                <div style="font-size: 0.875rem; color: #3b82f6; margin-top: 5px;">Buku Belum Kembali</div>
            </div>

            <!-- Total History Card -->
            <div style="flex: 1; min-width: 250px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border-top: 4px solid #8b5cf6;">
                <div style="color: #6b7280; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Total Riwayat</div>
                <div style="font-size: 2.25rem; font-weight: 700; color: #111827; margin-top: 5px;">{{ $historyCount ?? 0 }}</div>
                <div style="font-size: 0.875rem; color: #8b5cf6; margin-top: 5px;">Buku Telah Selesai</div>
            </div>

            <!-- Join Date Card -->
            <div style="flex: 1; min-width: 250px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border-top: 4px solid #10b981;">
                <div style="color: #6b7280; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Bergabung Sejak</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #111827; margin-top: 10px;">{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</div>
                <div style="font-size: 0.875rem; color: #10b981; margin-top: 5px;">Member Perpustakaan</div>
            </div>
        </div>

        <!-- NEW: ACTIVE LOANS TABLE -->
        <div class="card-custom" style="margin-bottom: 30px;">
            <div class="card-header card-header-dark" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);">
                <h3 class="card-title card-title-dark" style="font-size: 1.25rem;">📚 Peminjaman Aktif</h3>
                <div style="font-size: 0.85rem; opacity: 0.8;">Buku yang sedang Anda pinjam atau ajukan</div>
            </div>
            <div style="padding: 0;">
                @if(isset($activeLoans) && count($activeLoans) > 0)
                    <div style="overflow-x: auto;">
                        <table class="table-custom" style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f9fafb; border-bottom: 1px solid #e5e7eb; text-align: left;">
                                    <th style="padding: 15px 20px; font-weight: 600; color: #4b5563;">Buku</th>
                                    <th style="padding: 15px 20px; font-weight: 600; color: #4b5563;">Tanggal Pinjam</th>
                                    <th style="padding: 15px 20px; font-weight: 600; color: #4b5563;">Jatuh Tempo</th>
                                    <th style="padding: 15px 20px; font-weight: 600; color: #4b5563;">Status</th>
                                    <th style="padding: 15px 20px; font-weight: 600; color: #4b5563;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeLoans as $loan)
                                    <tr style="border-bottom: 1px solid #f3f4f6;">
                                        <td style="padding: 15px 20px; display: flex; align-items: center; gap: 15px;">
                                            @if($loan->gambar)
                                                <img src="{{ asset('storage/'.$loan->gambar) }}" style="width: 40px; height: 60px; object-fit: cover; border-radius: 4px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                                            @else
                                                <div style="width: 40px; height: 60px; background: #e5e7eb; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #9ca3af;">📘</div>
                                            @endif
                                            <div>
                                                <span style="font-weight: 500; color: #111827;">{{ $loan->judul }}</span>
                                                @if(isset($loan->perpanjangan) && $loan->perpanjangan > 0)
                                                    <div style="font-size: 11px; color: #059669;">(Diperpanjang {{ $loan->perpanjangan }}x)</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td style="padding: 15px 20px; color: #4b5563;">
                                            {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                                        </td>
                                        <td style="padding: 15px 20px; color: #4b5563;">
                                            @if($loan->dueDate)
                                                <span style="{{ $loan->isOverdue ? 'color: #ef4444; font-weight: bold;' : '' }}">
                                                    {{ $loan->dueDate->format('d M Y') }}
                                                    @if($loan->isOverdue)
                                                        <br><small style="color: #ef4444;">(Telat {{ $loan->daysLate }} hari!)</small>
                                                    @endif
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding: 15px 20px;">
                                            @if($loan->status == 'dipinjam')
                                                <span style="background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Sedang Dipinjam</span>
                                            @elseif($loan->status == 'menunggu_persetujuan')
                                                <span style="background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Menunggu Persetujuan</span>
                                            @else
                                                <span style="background: #e5e7eb; color: #374151; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{ ucfirst($loan->status) }}</span>
                                            @endif
                                        </td>
                                        <td style="padding: 15px 20px;">
                                            @if($loan->status == 'menunggu_persetujuan')
                                                <a href="/peminjaman/batal/{{ $loan->id }}" class="btn-custom btn-danger-custom" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Yakin ingin membatalkan peminjaman ini?')">Batalkan</a>
                                            @elseif($loan->status == 'dipinjam')
                                                @if(!$loan->isOverdue && ($loan->perpanjangan ?? 0) < 1)
                                                     <a href="/peminjaman/perpanjang/{{ $loan->id }}" class="btn-custom btn-primary-custom" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Perpanjang peminjaman buku ini selama 7 hari lagi?')">Perpanjang</a>
                                                @else
                                                     <button class="btn-custom btn-secondary-custom" style="padding: 5px 10px; font-size: 12px; opacity: 0.5; cursor: not-allowed;" disabled>Perpanjang</button>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="padding: 30px; text-align: center; color: #6b7280;">
                        Belum ada buku yang sedang dipinjam. <a href="/koleksi" style="color: #3b82f6; text-decoration: none;">Cari buku yuk!</a>
                    </div>
                @endif
            </div>
            @if(isset($recentHistory) && count($recentHistory) > 0)
             <div style="padding: 15px 20px; background: #f9fafb; border-top: 1px solid #e5e7eb; text-align: right;">
                 <a href="/riwayat" style="color: #4b5563; font-size: 0.875rem; text-decoration: none; font-weight: 500;">Lihat Riwayat Lengkap &rarr;</a>
             </div>
            @endif
        </div>

        <!-- PROFILE SETTINGS (Original Form) -->
        <div class="card-custom" style="max-width: 100%; margin: 0 auto;">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">⚙️ Pengaturan Akun</h2>
            </div>
            
            <div style="padding: 30px;">
                @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
                @endif

                <form action="/profile/update" method="POST">
                    @csrf
                    
                    <div class="form-group" style="text-align: center; margin-bottom: 30px;">
                        <div style="width: 100px; height: 100px; background: #e5e7eb; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 40px; color: #4b5563; font-weight: bold; margin-bottom: 10px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h3 style="margin: 0; color: #111827;">{{ $user->name }}</h3>
                        <p style="margin: 5px 0 0; color: #6b7280;">{{ $user->nama_level ?? 'User' }}</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-input" value="{{ $user->name }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-input" value="{{ $user->email }}" disabled style="background-color: #f3f4f6; cursor: not-allowed;">
                            <small class="text-muted">Email cannot be changed.</small>
                        </div>
                    </div>

                    <div style="border-top: 1px solid #e5e7eb; margin: 20px 0; padding-top: 20px;">
                        <h4 style="margin-bottom: 15px; color: #374151;">Role Information</h4>
                        
                        @if(strtolower($user->nama_level) == 'penjaga' || strtolower($user->nama_level) == 'admin' || strtolower($user->nama_level) == 'super admin')
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="no_hp" class="form-input" value="{{ $user->no_hp ?? '' }}" placeholder="0812...">
                            </div>
                        @endif

                        @if(strtolower($user->nama_level) == 'peminjam' || strtolower($user->nama_level) == 'tamu' )
                            <div class="form-group">
                                <label class="form-label">Gender</label>
                                <select name="jenis_kelamin" class="form-input">
                                    <option value="-" {{ ($user->jenis_kelamin ?? '-') == '-' ? 'selected' : '' }}>- Select -</option>
                                    <option value="Laki-laki" {{ ($user->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ ($user->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    <div style="border-top: 1px solid #e5e7eb; margin: 20px 0; padding-top: 20px;">
                        <h4 style="margin-bottom: 15px; color: #374151;">Security</h4>
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Leave blank to keep current password">
                        </div>
                    </div>

                    <div style="margin-top: 30px; text-align: right;">
                        <button type="submit" class="btn-custom btn-primary-custom" style="padding: 10px 30px;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
