<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">
            <div class="card-header card-header-dark" style="display: flex; justify-content: space-between; align-items: center;">
                <h2 class="card-title card-title-dark">📚 Data Kategori</h2>
                <button id="btnOpenAdd" class="btn-custom btn-primary-custom">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </button>
            </div>
            
            <div style="padding: 20px;">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table id="tableKategori" class="table-custom" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama Kategori</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori as $index => $k)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $k->nama_kategori }}</td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <button class="btn-custom btn-warning-custom btn-sm js-open-edit" 
                                            data-id="{{ $k->id }}" 
                                            data-nama="{{ $k->nama_kategori }}">
                                            Edit
                                        </button>
                                        <a href="/datakategori/hapus/{{ $k->id }}" class="btn-custom btn-danger-custom btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Data buku yang terkait mungkin akan error jika tidak dicek terlebih dahulu.');">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Add Modal -->
<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Kategori</h3>
            <button type="button" class="btn-close-modal js-close-add">&times;</button>
        </div>
        <form action="/datakategori/store" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-input" required placeholder="Masukkan nama kategori...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-custom btn-secondary-custom js-close-add">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Custom Edit Modal -->
<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Edit Kategori</h3>
            <button type="button" class="btn-close-modal js-close-edit">&times;</button>
        </div>
        <form action="/datakategori/update" method="POST">
            @csrf
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_nama" class="form-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-custom btn-secondary-custom js-close-edit">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addModal = document.getElementById('addModal');
        const editModal = document.getElementById('editModal');
        const btnAdd = document.getElementById('btnOpenAdd');
        
        // Add Modal Logic
        function openAdd() {
            addModal.style.display = 'flex';
            setTimeout(() => addModal.style.opacity = '1', 10);
        }
        function closeAdd() {
            addModal.style.opacity = '0';
            setTimeout(() => addModal.style.display = 'none', 300);
        }

        if(btnAdd) btnAdd.addEventListener('click', openAdd);
        
        document.querySelectorAll('.js-close-add').forEach(btn => {
            btn.addEventListener('click', closeAdd);
        });

        // Edit Modal Logic
        function openEdit(id, nama) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            editModal.style.display = 'flex';
            setTimeout(() => editModal.style.opacity = '1', 10);
        }
        function closeEdit() {
            editModal.style.opacity = '0';
            setTimeout(() => editModal.style.display = 'none', 300);
        }

        // Delegate click for edit buttons (since table might rerender or plain robustness)
        document.body.addEventListener('click', function(e) {
            if (e.target.classList.contains('js-open-edit') || e.target.closest('.js-open-edit')) {
                const btn = e.target.classList.contains('js-open-edit') ? e.target : e.target.closest('.js-open-edit');
                const id = btn.dataset.id;
                const nama = btn.dataset.nama;
                openEdit(id, nama);
            }
        });

        document.querySelectorAll('.js-close-edit').forEach(btn => {
            btn.addEventListener('click', closeEdit);
        });

        // Outside Click
        window.addEventListener('click', function(e) {
            if (e.target === addModal) closeAdd();
            if (e.target === editModal) closeEdit();
        });
    });
</script>
