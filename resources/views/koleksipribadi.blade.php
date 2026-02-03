<div class="content-wrapper">
    <div class="container">
        
        <!-- Header -->
        <div class="card-custom mb-4" style="margin-bottom: 24px;">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">❤️ Koleksi Pribadi Saya</h2>
            </div>
        </div>

        <!-- Book Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px;">
            @forelse($buku as $b)
            <div class="card-custom" style="display: flex; flex-direction: column; height: 100%; transition: transform 0.2s; overflow: hidden; position: relative;">
                <!-- Remove Button (Top Right) -->
                <button class="remove-bookmark-btn" data-id="{{ $b->id }}" style="position: absolute; top: 10px; right: 10px; z-index: 10; background: rgba(0,0,0,0.5); color: white; border: none; border-radius: 50%; width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    &times;
                </button>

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
                    
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 10px; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); color: white; font-size: 11px;">
                        Disimpan: {{ \Carbon\Carbon::parse($b->saved_at)->diffForHumans() }}
                    </div>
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
                <p>Belum ada buku di Koleksi Pribadi.</p>
                <a href="/koleksi" class="btn-custom btn-primary-custom" style="display:inline-block; margin-top:10px;">Cari Buku</a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const removeBtns = document.querySelectorAll('.remove-bookmark-btn');
        removeBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if(!confirm('Hapus dari koleksi pribadi?')) return;
                
                const bookId = this.getAttribute('data-id');
                const card = this.closest('.card-custom');

                fetch(`/api/bookmark/${bookId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'removed') {
                        card.style.opacity = '0';
                        setTimeout(() => card.remove(), 300);
                    }
                });
            });
        });
    });
</script>
