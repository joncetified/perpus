<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">

            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Daftar Buku</h2>
                <div style="display:flex; gap:10px; align-items:center;">
                    <button onclick="openAddBookModal()" class="btn-custom btn-primary-custom">
                        + Tambah Buku
                    </button>
                </div>
            </div>

            <div style="padding:24px;">
                <div class="table-responsive">
                    <table class="table-custom" id="tableLaporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                                <th>Kategori</th>
                                <th>Foto</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead> 
                    <tbody>
                        @foreach($buku as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-medium">{{ $b->judul }}</td>
                            <td>{{ $b->nama_penulis ?? $b->penulis }}</td>
                            <td>{{ $b->nama_penerbit ?? $b->penerbit }}</td>
                            <td>{{ $b->tahun }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>{{ $b->nama_kategori ?? $b->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                @if($b->foto)
                                <img src="{{ asset('storage/'.$b->foto) }}" width="50" style="border-radius: 4px;">
                                @else
                                <span style="color: #6b7280; font-size: 12px;">No Image</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button 
                                    type="button"
                                    class="btn-edit-book btn-custom btn-warning-custom"
                                    id="editBtn-{{ $b->id }}"
                                    data-id="{{ $b->id }}"
                                    data-judul="{{ $b->judul }}"
                                    data-penulis="{{ $b->penulis_id }}"
                                    data-penerbit="{{ $b->penerbit_id }}"
                                    data-tahun="{{ $b->tahun }}"
                                    data-stok="{{ $b->stok }}"
                                    data-kategori_id="{{ $b->kategori_id }}">
                                    Edit
                                </button>

                                <button
                                 type="button"
                                 class="btn-custom btn-danger-custom btn-delete"
                                 onclick="confirmDelete('/databuku/delete/{{ $b->id }}', 'Buku: {{ $b->judul }}')">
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

<div id="bookModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="bookModalTitle" class="modal-title">Tambah Buku Baru</h3>
            <button onclick="closeBookModal()" class="btn-close-modal">&times;</button>
        </div>
        
        <form id="bookModalForm" method="POST" action="" enctype="multipart/form-data">
            @csrf
            <div id="bookMethodContainer"></div>

            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" id="bookJudul" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Penulis</label>
                    <select name="penulis_id" id="bookPenulis" class="form-input" required>
                        <option value="">-- Pilih Penulis --</option>
                        @foreach($penulis as $ps)
                        <option value="{{ $ps->id }}">{{ $ps->nama_penulis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Penerbit</label>
                    <select name="penerbit_id" id="bookPenerbit" class="form-input" required>
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($penerbit as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->nama_penerbit }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun" id="bookTahun" class="form-input" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" id="bookStok" class="form-input" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" id="bookKategori" class="form-input" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Foto Sampul</label>
                    <input type="file" name="foto" class="form-input" style="padding-top: 8px;">
                    <small style="color: #9ca3af; display: block; margin-top: 5px;">*Biarkan kosong jika tidak ingin mengganti foto saat edit.</small>
                </div>

            </div>
            
            <div class="modal-footer">
                <button type="button" onclick="closeBookModal()" class="btn-custom btn-secondary-custom">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI (DELETE, EDIT, RESET) -->
<div id="confirmationModal" class="modal" style="display: none;">
    <div class="modal-content">
        <p id="confirmationMessage" style="font-weight: 500; margin-bottom: 20px;">Apakah Anda yakin?</p>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button id="confirmCancel" class="btn-close" style="width: 100px;">Batal</button>
            <button id="confirmOk" class="btn-close" style="width: 100px; background-color: #dc2626; color: white;">Ya</button>
        </div>
    </div>
</div>