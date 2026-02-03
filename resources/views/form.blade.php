<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ !empty($p) && $p ? 'Edit Buku' : 'Tambah Buku' }}</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bodymenu">
  <div class="content-wrapper">
    <div class="container">
      <div class="card-custom">
        <div class="card-header card-header-dark">
          <h3 class="card-title card-title-dark">{{ !empty($p) && $p ? 'Edit Buku' : 'Tambah Buku' }}</h3>
        </div>
        <div style="padding:24px;">
          <form 
            action="@if(!empty($p) && $p) {{ url('/databuku/update/'.$buku->id) }} @else {{ url('/databuku/save') }} @endif" 
            method="POST" 
            enctype="multipart/form-data"
          >
            @csrf

            @if(!empty($p) && $p)
              <input type="hidden" name="id" value="{{ $buku->id }}">
            @endif

            <div class="form-group">
              <label>Judul</label>
              <input type="text" name="judul" class="form-input" value="{{ old('judul', $buku->judul ?? '') }}" required>
            </div>

            <div class="form-group">
              <label>Penulis</label>
              <select name="penulis_id" class="form-select" required>
                <option value="">Pilih Penulis</option>
                @foreach($penulis as $pen)
                  <option 
                    value="{{ $pen->id }}" 
                    {{ (!empty($buku) && $buku->penulis_id == $pen->id) ? 'selected' : '' }}
                  >
                    {{ $pen->nama_penulis }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>Penerbit</label>
              <select name="penerbit_id" class="form-select" required>
                <option value="">Pilih Penerbit</option>
                @foreach($penerbit as $pn)
                  <option 
                    value="{{ $pn->id }}" 
                    {{ (!empty($buku) && $buku->penerbit_id == $pn->id) ? 'selected' : '' }}
                  >
                    {{ $pn->nama_penerbit }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>Kategori</label>
              <select name="kategori_id" class="form-select" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategori as $kat)
                  <option 
                    value="{{ $kat->id }}" 
                    {{ (!empty($buku) && $buku->kategori_id == $kat->id) ? 'selected' : '' }}
                  >
                    {{ $kat->nama_kategori }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group" style="display:flex; gap:15px;">
              <div style="flex:1;">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-input" value="{{ old('tahun', $buku->tahun ?? '') }}" required>
              </div>
              <div style="flex:1;">
                <label>Stok</label>
                <input type="number" name="stok" class="form-input" value="{{ old('stok', $buku->stok ?? '') }}" required>
              </div>
            </div>

            <div class="form-group">
              <label>Foto</label>
              <input type="file" name="foto" class="form-input" accept="image/*">
              @if(!empty($buku) && $buku->foto)
                <div class="mt-2">
                  <img src="{{ asset('storage/'.$buku->foto) }}" width="100" style="border-radius:6px;" alt="Cover Buku">
                </div>
              @endif
            </div>

            <div class="modal-footer" style="padding:0; margin-top:12px; background:transparent; border-top:none;">
              <a href="/databuku" class="btn-custom btn-secondary-custom">Kembali</a>
              <button type="submit" class="btn-custom btn-success-custom">
                {{ !empty($p) && $p ? 'Update' : 'Simpan' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/js.js') }}"></script>
</body>
</html>
