<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">

            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Data Buku Masuk</h2>
                <div style="display:flex; gap:10px; align-items:center;">
                    <button onclick="openAddModal()" class="btn-custom btn-primary-custom">
                        + Tambah Data
                    </button>
                </div>
            </div>

            <div style="padding: 24px;">
                <div class="table-responsive">
                    <table class="table-custom" id="tableLaporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                                <th>Tanggal Masuk</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>  
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($data as $d)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="font-medium">{{ $d->judul }}</td>
                            <td>{{ $d->jumlah }}</td>
                            <td class="tgl-pinjam">{{ $d->tanggal_masuk }}</td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button 
                                        type="button"
                                        class="btn-custom btn-warning-custom"
                                        onclick="confirmOpenEdit(this)"
                                        data-id="{{ $d->id }}"
                                        data-book_id="{{ $d->book_id }}"
                                        data-judul="{{ $d->judul }}"
                                        data-jumlah="{{ $d->jumlah }}"
                                        data-tanggal="{{ $d->tanggal_masuk }}">
                                        Edit
                                    </button>

                                <!-- Tombol Hapus -->
                                <!-- Tombol Hapus -->
                                <button 
                                   type="button"
                                   class="btn-custom btn-danger-custom"
                                   onclick="confirmDelete('/datamasuk/hapus/{{ $d->id }}', 'Data Masuk: {{ $d->judul }}')">
                                   Hapus
                               </button>
                           </div>
                       </td>
                   </tr>
                   @endforeach
               </tbody>
           </table>
           <!-- Pesan Kosong -->
           <div id="noDataMessage" class="no-data-message">
               <p style="font-size: 1.1rem;">Tidak ada data pada rentang tanggal tersebut.</p>
           </div>       </div>
   </div>
</div>
</div>

<div id="dataModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modalTitle" class="modal-title">Tambah Data Masuk</h3>
            <button onclick="closeModal()" class="btn-close-modal">&times;</button>
        </div>
        
        <form id="modalForm" method="POST" action="">
            @csrf
            <div id="methodInputContainer"></div>

            <div class="modal-body">

                <div class="form-group">
                    <input type="hidden" name="id" id="idbuku" class="form-input">
                </div>

                <div class="form-group">
                    <label>Pilih Buku</label>
                    <select name="book_id" id="inputBookId" class="form-input" required>
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach($books as $b)
                        <option value="{{ $b->id }}">{{ $b->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" id="inputJumlah" class="form-input" required placeholder="0">
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" id="inputTanggal" class="form-input" required>
                </div>

            </div>
            
            <div class="modal-footer">
                <button type="button" onclick="closeModal()" class="btn-custom btn-secondary-custom">Batal</button>
                <button type="submit" class="btn-custom btn-primary-custom">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Data Masuk';
        document.getElementById('modalForm').action = '/datamasuk/store';
        document.getElementById('methodInputContainer').innerHTML = ''; // Clear PUT method if any
        
        // Reset inputs
        document.getElementById('idbuku').value = '';
        document.getElementById('inputBookId').value = '';
        document.getElementById('inputJumlah').value = '';
        document.getElementById('inputTanggal').value = '';

        // Show modal
        const modal = document.getElementById('dataModal');
        modal.style.display = 'flex';
        setTimeout(() => { modal.classList.add('active'); }, 10);
    }

    // Safe Edit Confirmation
    function confirmOpenEdit(button) {
        if (typeof confirmEdit === 'function') {
            confirmEdit('Edit data masuk ini?', function() {
                openEditModal(button);
            });
        } else {
            // Fallback
            openEditModal(button);
        }
    }



    function openEditModal(button) {
        // Get data from button attributes
        const id = button.getAttribute('data-id');
        const bookId = button.getAttribute('data-book_id');
        const jumlah = button.getAttribute('data-jumlah');
        const tanggal = button.getAttribute('data-tanggal');

        document.getElementById('modalTitle').innerText = 'Edit Data Masuk';
        // Post to static route
        document.getElementById('modalForm').action = '/datamasuk/update';
        
        // Inject Hidden ID
        document.getElementById('methodInputContainer').innerHTML = '<input type="hidden" name="id" value="' + id + '">';

        // Populate fields
        document.getElementById('idbuku').value = id;
        document.getElementById('inputBookId').value = bookId;
        document.getElementById('inputJumlah').value = jumlah;
        document.getElementById('inputTanggal').value = tanggal;

        // Show modal
        const modal = document.getElementById('dataModal');
        modal.style.display = 'flex';
        setTimeout(() => { modal.classList.add('active'); }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('dataModal');
        modal.classList.remove('active');
        setTimeout(() => { modal.style.display = 'none'; }, 300);
    }

    // Close on outside click
    window.onclick = function(event) {
        const modal = document.getElementById('dataModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>