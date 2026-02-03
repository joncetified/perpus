<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">
            <div class="card-header" style="background-color: #1f2937; border-bottom: 1px solid #374151; padding: 20px;">
                <h2 class="card-title" style="color: white; font-size: 1.5rem; margin: 0;">Pengaturan Hari Libur</h2>
                <p style="color: #9ca3af; margin: 5px 0 0 0; font-size: 0.9rem;">
                    Tanggal yang ditambahkan di sini tidak akan dihitung sebagai hari denda.
                </p>
            </div>

            <div style="padding: 24px;">
                
                @if(session('success'))
                    <div class="alert-success-custom" style="margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert-error-custom" style="margin-bottom: 20px;">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert-error-custom" style="margin-bottom: 20px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    
                    <!-- FORM ADD -->
                    <div style="flex: 1; min-width: 300px;">
                        <div style="background-color: #f3f4f6; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
                            <h3 style="margin-top: 0; color: #1f2937;">Tambah Hari Libur</h3>
                            <form action="/holidays/store" method="POST">
                                @csrf
                                <div style="margin-bottom: 15px;">
                                    <label class="form-label" style="display: block; margin-bottom: 5px; color: #374151;">Tanggal</label>
                                    <input type="date" name="date" class="form-input" required style="width: 100%;">
                                </div>
                                <div style="margin-bottom: 15px;">
                                    <label class="form-label" style="display: block; margin-bottom: 5px; color: #374151;">Keterangan</label>
                                    <input type="text" name="description" class="form-input" placeholder="Contoh: Libur Nasional" required style="width: 100%;">
                                </div>
                                <button type="submit" class="btn-custom btn-primary-custom" style="width: 100%;">
                                    Simpan Hari Libur
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- LIST HOLIDAYS -->
                    <div style="flex: 2; min-width: 300px;">
                        <h3 style="margin-top: 0; color: #1f2937;">Daftar Hari Libur</h3>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th style="width: 150px;">Tanggal</th>
                                        <th>Keterangan</th>
                                        <th style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($holidays as $h)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td style="font-weight: bold; color: #dc2626;">
                                                {{ \Carbon\Carbon::parse($h->date)->format('d M Y') }}
                                            </td>
                                            <td>{{ $h->description }}</td>
                                            <td>
                                                <a href="/holidays/delete/{{ $h->id }}" onclick="return confirm('Hapus hari libur ini?')" 
                                                   class="btn-custom btn-danger-custom" style="padding: 5px 10px; font-size: 0.8rem;">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" style="text-align: center; color: #9ca3af; padding: 20px;">
                                                Belum ada data hari libur.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
