<table>
    <thead>
        <tr>
            <td colspan="8" style="text-align: center; font-weight: bold; font-size: 16px;">{{ $companyName }}</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; font-size: 12px;">{{ $companyAddress }}</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; font-size: 12px;">Telp: {{ $companyPhone }}</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline;">LAPORAN PEMINJAMAN BUKU</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; font-size: 11px; font-style: italic;">
                @if(isset($from) && isset($to) && $from && $to)
                    Periode: {{ date('d F Y', strtotime($from)) }} - {{ date('d F Y', strtotime($to)) }}
                @elseif(isset($from) && $from)
                    Periode: Dari {{ date('d F Y', strtotime($from)) }}
                @elseif(isset($to) && $to)
                    Periode: Sampai {{ date('d F Y', strtotime($to)) }}
                @else
                    Semua Periode
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="8"></td> 
        </tr>

        {{-- Summary Statistics --}}
        @php
            $totalTransaksi = count($laporan);
            $totalPinjam = $laporan->filter(function ($value) { return strtolower($value->status) == 'dipinjam'; })->count();
            $totalKembali = $laporan->filter(function ($value) { return strtolower($value->status) == 'dikembalikan'; })->count();
        @endphp
        <tr>
            <td colspan="2" style="font-weight: bold;">Total Transaksi: {{ $totalTransaksi }}</td>
            <td colspan="3" style="font-weight: bold;">Sedang Dipinjam: {{ $totalPinjam }}</td>
            <td colspan="3" style="font-weight: bold;">Dikembalikan: {{ $totalKembali }}</td>
        </tr>
        <tr>
            <td colspan="8"></td> 
        </tr>

        <tr>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">No</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Nama Peminjam</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Judul Buku</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Kategori</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Tanggal Pinjam</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Tanggal Kembali</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Status</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $data)
        @php
            // Logic Telat (Default 7 Hari)
            $tglPinjam = strtotime($data->tanggal_pinjam);
            $dueDate = strtotime('+7 days', $tglPinjam);
            
            $tglKembali = $data->tanggal_kembali ? strtotime($data->tanggal_kembali) : time();
            $statusLower = strtolower($data->status);
            $isLate = false;
            $lateDays = 0;

            if ( ($statusLower == 'dipinjam' && time() > $dueDate) || 
                 ($statusLower == 'dikembalikan' && $tglKembali > $dueDate) ) {
                $isLate = true;
                $diff = $tglKembali - $dueDate;
                $lateDays = ceil($diff / (60 * 60 * 24));
            }
        @endphp
        <tr>
            <td style="border: 1px solid #000000; text-align: center; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $loop->iteration }}</td>
            <td style="border: 1px solid #000000; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $data->nama_peminjam }}</td>
            <td style="border: 1px solid #000000; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $data->judul_buku }}</td>
            <td style="border: 1px solid #000000; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $data->kategori ?? '-' }}</td>
            <td style="border: 1px solid #000000; text-align: center; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $data->tanggal_pinjam }}</td>
            <td style="border: 1px solid #000000; text-align: center; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">{{ $data->tanggal_kembali ?? '-' }}</td>
            <td style="border: 1px solid #000000; text-align: center; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">
                {{ ucfirst($data->status) }}
            </td>
            <td style="border: 1px solid #000000; text-align: center; color: #ff0000; {{ $isLate ? 'background-color: #ffe6e6;' : '' }}">
                @if($isLate)
                    Telat {{ $lateDays }} Hari
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
