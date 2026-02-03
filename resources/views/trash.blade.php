<div class="content-wrapper">
    <div class="container">
        
        <div class="card-custom">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Trash Bin - Restore Data</h2>
            </div>
            
            <div style="padding: 24px;">
                @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        {{ session('error') }}
                    </div>
                @endif

                <h3 style="margin-top: 0;">Deleted Books</h3>
                @if($deletedBooks->isEmpty())
                    <p class="text-muted">No deleted books found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deletedBooks as $book)
                                    <tr>
                                        <td>{{ $book->judul }}</td>
                                        <td>{{ $book->nama_penulis }}</td>
                                        <td>{{ $book->deleted_at }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="#" class="btn-custom btn-success-custom" onclick="showRestoreModal('/restore/books/{{ $book->id }}'); return false;">Restore</a>
                                                <button type="button" class="btn-custom btn-danger-custom" onclick="showDeleteModal('/force-delete/books/{{ $book->id }}')">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <hr style="margin: 30px 0;">

                <h3>Deleted Categories</h3>
                @if($deletedKategori->isEmpty())
                    <p class="text-muted">No deleted categories found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deletedKategori as $cat)
                                    <tr>
                                        <td>{{ $cat->nama_kategori }}</td>
                                        <td>{{ $cat->deleted_at }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="#" class="btn-custom btn-success-custom" onclick="showRestoreModal('/restore/kategori/{{ $cat->id }}'); return false;">Restore</a>
                                                <button type="button" class="btn-custom btn-danger-custom" onclick="showDeleteModal('/force-delete/kategori/{{ $cat->id }}')">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <hr style="margin: 30px 0;">

                <h3>Deleted Users</h3>
                @if($deletedUsers->isEmpty())
                    <p class="text-muted">No deleted users found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Level</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deletedUsers as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->nama_level }}</td>
                                        <td>{{ $user->deleted_at }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="#" class="btn-custom btn-success-custom" onclick="showRestoreModal('/restore/users/{{ $user->id }}'); return false;">Restore</a>
                                                <button type="button" class="btn-custom btn-danger-custom" onclick="showDeleteModal('/force-delete/users/{{ $user->id }}')">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <hr style="margin: 30px 0;">

                <h3>Deleted Peminjaman</h3>
                @if($deletedPeminjaman->isEmpty())
                    <p class="text-muted">No deleted peminjaman found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deletedPeminjaman as $p)
                                    <tr>
                                        <td>{{ $p->nama_peminjam }}</td>
                                        <td>{{ $p->judul_buku }}</td>
                                        <td>{{ $p->deleted_at }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="#" class="btn-custom btn-success-custom" onclick="showRestoreModal('/restore/peminjaman_buku/{{ $p->id }}'); return false;">Restore</a>
                                                <button type="button" class="btn-custom btn-danger-custom" onclick="showDeleteModal('/force-delete/peminjaman_buku/{{ $p->id }}')">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <hr style="margin: 30px 0;">

                <h3>Deleted Buku Masuk</h3>
                @if($deletedDataMasuk->isEmpty())
                    <p class="text-muted">No deleted buku masuk found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Jumlah</th>
                                    <th>Tgl Masuk</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deletedDataMasuk as $bm)
                                    <tr>
                                        <td>{{ $bm->judul_buku }}</td>
                                        <td>{{ $bm->jumlah }}</td>
                                        <td>{{ $bm->tanggal_masuk }}</td>
                                        <td>{{ $bm->deleted_at }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="#" class="btn-custom btn-success-custom" onclick="showRestoreModal('/restore/data_masuk_buku/{{ $bm->id }}'); return false;">Restore</a>
                                                <button type="button" class="btn-custom btn-danger-custom" onclick="showDeleteModal('/force-delete/data_masuk_buku/{{ $bm->id }}')">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Custom Delete Confirmation Modal -->
<div id="customDeleteModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Konfirmasi Hapus Permanen</h3>
        </div>
        <div class="modal-body">
            <p><strong>PERINGATAN:</strong> Data yang dihapus tidak dapat dikembalikan lagi. Apakah Anda yakin ingin melanjutkan penghapusan secara permanen?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="btn-modal btn-modal-confirm">Delete Permanently</a>
        </div>
    </div>
</div>
