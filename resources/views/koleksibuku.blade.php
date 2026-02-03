<div class="content-wrapper">
    <div class="container">
        
        <!-- Header & Filter -->
        <div class="card-custom mb-4" style="margin-bottom: 24px;">
            <div class="card-header card-header-dark" style="display:flex; justify-content:space-between; align-items:center;">
                <h2 class="card-title card-title-dark">Koleksi Buku</h2>
                <!-- Filter Form Inline -->
                <form method="GET" action="/koleksi" style="display:flex; gap:10px; margin:0; flex-wrap: wrap; position: relative;">
                    <!-- Search Input Wrapper -->
                    <div style="position: relative;">
                        <input type="text" name="q" id="searchInput" value="{{ request('q') }}" placeholder="Cari judul/penulis..." class="form-input" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #4b5563; background: #374151; color: white; min-width: 250px;" autocomplete="off">
                        <!-- Autocomplete Dropdown -->
                        <div id="searchResults" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: none; z-index: 1000; overflow: hidden; margin-top: 4px;"></div>
                    </div>

                    <select name="kategori_id" class="form-input" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #4b5563; background: #374151; color: white;">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $k)
                        <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-custom btn-primary-custom">Cari</button>
                </form>
            </div>
        </div>

        <!-- Book Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px;">
            @forelse($buku as $b)
            <div class="card-custom" style="display: flex; flex-direction: column; height: 100%; transition: transform 0.2s; overflow: hidden;">
                <!-- Cover Image -->
                <div style="height: 300px; background: #f3f4f6; position: relative; overflow: hidden;">
                    @if($b->foto)
                        <img src="{{ asset('storage/'.$b->foto) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $b->judul }}">
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #9ca3af; flex-direction: column;">
                            <svg style="width: 48px; height: 48px; margin-bottom: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>No Cover</span>
                        </div>
                    @endif
                    
                    <!-- Category Badge -->
                    <div style="position: absolute; top: 10px; right: 10px;">
                        <span class="badge-pill" style="background: rgba(0,0,0,0.6); color: white; backdrop-filter: blur(4px);">
                            {{ $b->nama_kategori }}
                        </span>
                    </div>

                    <!-- Bookmark Button -->
                    <button class="bookmark-btn" data-id="{{ $b->id }}" style="position: absolute; top: 10px; left: 10px; border: none; background: rgba(255,255,255,0.8); border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        @if(in_array($b->id, $bookmarks ?? []))
                            <svg class="heart-icon filled" style="width: 20px; height: 20px; color: #ef4444;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg> 
                        @else
                            <svg class="heart-icon outline" style="width: 20px; height: 20px; color: #9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        @endif
                    </button>
                </div>

                <!-- Content -->
                <div style="padding: 16px; flex: 1; display: flex; flex-direction: column;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin: 0 0 4px 0; color: var(--text-primary); line-height: 1.4;">
                        {{ Str::limit($b->judul, 40) }}
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0 0 12px 0;">
                        {{ $b->nama_penulis }}
                    </p>

                    <div style="margin-top: auto;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-size: 0.85rem; color: var(--text-secondary);">Tahun: <b>{{ $b->tahun }}</b></span>
                            @if($b->stok > 0)
                                <span class="badge-pill badge-success">Stok: {{ $b->stok }}</span>
                            @else
                                <span class="badge-pill badge-danger">Habis</span>
                            @endif
                        </div>

                        <!-- Action Button -->
                        @if(isset($activeLoanCount) && $activeLoanCount >= 3)
                             <button class="btn-custom btn-secondary-custom" style="width: 100%; cursor: not-allowed;" disabled>
                                Batas Pinjam Penuh (3)
                            </button>
                        @elseif(isset($activeLoansMap) && array_key_exists($b->id, $activeLoansMap))
                            @php $status = $activeLoansMap[$b->id]; @endphp
                            <button class="btn-custom btn-secondary-custom" style="width: 100%; cursor: not-allowed; background-color: {{ $status == 'menunggu_persetujuan' ? '#f59e0b' : '#374151' }}; color: white;" disabled>
                                {{ $status == 'menunggu_persetujuan' ? 'Menunggu Persetujuan' : 'Sedang Dipinjam' }}
                            </button>
                        @elseif($b->stok > 0)
                            <form action="/peminjaman/pinjam/{{ $b->id }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-custom btn-primary-custom" style="width: 100%;">
                                    Pinjam Buku
                                </button>
                            </form>
                        @else
                            <button class="btn-custom btn-secondary-custom" style="width: 100%; cursor: not-allowed; opacity: 0.7;" disabled>
                                Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
                <p>Tidak ada buku yang ditemukan.</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        let timeout = null;

        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value;

            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }

            timeout = setTimeout(() => {
                fetch(`/api/search-books?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        searchResults.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(book => {
                                const div = document.createElement('div');
                                div.style.padding = '10px 15px';
                                div.style.cursor = 'pointer';
                                div.style.borderBottom = '1px solid #f3f4f6';
                                div.style.color = '#1f2937';
                                div.style.fontSize = '14px';
                                div.style.display = 'flex';
                                div.style.alignItems = 'center';
                                div.style.gap = '10px';
                                
                                // Cover Icon
                                const img = document.createElement('img');
                                if(book.foto) {
                                    img.src = '/storage/' + book.foto;
                                } else {
                                    img.src = 'https://via.placeholder.com/30x45?text=B';
                                }
                                img.style.width = '30px';
                                img.style.height = '45px';
                                img.style.objectFit = 'cover';
                                img.style.borderRadius = '3px';
                                
                                const textDiv = document.createElement('div');
                                textDiv.innerHTML = `<strong>${book.judul}</strong><br><span style="color:#6b7280; font-size:12px;">${book.nama_penulis}</span>`;

                                div.appendChild(img);
                                div.appendChild(textDiv);

                                div.addEventListener('mouseenter', () => div.style.background = '#f9fafb');
                                div.addEventListener('mouseleave', () => div.style.background = 'white');

                                div.addEventListener('click', () => {
                                    searchInput.value = book.judul;
                                    searchResults.style.display = 'none';
                                    searchInput.form.submit();
                                });

                                searchResults.appendChild(div);
                            });
                            searchResults.style.display = 'block';
                        } else {
                            searchResults.style.display = 'none';
                        }
                    });
            }, 300); // Debounce 300ms
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput && e.target !== searchResults) {
                searchResults.style.display = 'none';
            }
        });

        // Bookmark Toggle Logic
        const bookmarkBtns = document.querySelectorAll('.bookmark-btn');
        bookmarkBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); // Prevent card click if any
                const bookId = this.getAttribute('data-id');
                const iconContainer = this;
                
                // Optimistic UI Update
                // We'll flip the icon immediately, then revert if error.
                // But better to just wait 100ms.
                
                fetch(`/api/bookmark/${bookId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'added') {
                        iconContainer.innerHTML = '<svg class="heart-icon filled" style="width: 20px; height: 20px; color: #ef4444;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';
                        // Optional: Add simple animation
                        iconContainer.style.transform = 'scale(1.2)';
                        setTimeout(() => iconContainer.style.transform = 'scale(1)', 200);
                    } else if (data.status === 'removed') {
                        iconContainer.innerHTML = '<svg class="heart-icon outline" style="width: 20px; height: 20px; color: #9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>';
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const borrowForms = document.querySelectorAll('form[action^="/peminjaman/pinjam/"]');
        
        borrowForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Check if globalModalExists
                const modal = document.getElementById('globalModal');
                if (modal) {
                    document.getElementById('globalModalTitle').innerText = 'Konfirmasi Peminjaman';
                    document.getElementById('globalModalMessage').innerText = 'Apakah Anda yakin ingin meminjam buku ini?';
                    
                    const confirmBtn = document.getElementById('globalConfirmBtn');
                    // We need to trigger form submit on confirm
                    // Remove href, add onclick
                    confirmBtn.removeAttribute('href');
                    confirmBtn.onclick = function() {
                        form.submit();
                        closeGlobalModal();
                    };
                    
                    openGlobalModal();
                } else {
                    if(confirm('Apakah Anda yakin ingin meminjam buku ini?')) {
                        form.submit();
                    }
                }
            });
        });
    });

    // Helper to open global modal (if not defined in script.js)
    function openGlobalModal() {
        const modal = document.getElementById('globalModal');
        if(modal) {
            modal.style.display = 'flex';
            setTimeout(() => { modal.style.opacity = '1'; }, 10);
        }
    }
    
    function closeGlobalModal() {
        const modal = document.getElementById('globalModal');
        if(modal) {
            modal.style.opacity = '0';
            setTimeout(() => { modal.style.display = 'none'; }, 300);
        }
    }
</script>
