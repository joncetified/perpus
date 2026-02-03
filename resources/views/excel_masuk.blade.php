<table>
    <thead>
        <tr>
            <td colspan="5" style="text-align: center; font-weight: bold; font-size: 16px;">{{ $companyName }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: center; font-size: 12px;">{{ $companyAddress }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: center; font-size: 12px;">Telp: {{ $companyPhone }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline;">LAPORAN BUKU MASUK</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: center; font-size: 12px;">
                @if(isset($from) && isset($to) && $from && $to)
                    Periode: {{ \Carbon\Carbon::parse($from)->format('d-m-Y') }} - {{ \Carbon\Carbon::parse($to)->format('d-m-Y') }}
                @elseif(isset($from) && $from)
                    Periode: Dari {{ \Carbon\Carbon::parse($from)->format('d-m-Y') }}
                @elseif(isset($to) && $to)
                    Periode: Sampai {{ \Carbon\Carbon::parse($to)->format('d-m-Y') }}
                @else
                    Semua Periode
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="5"></td> <!-- Spacer -->
        </tr>
        <tr>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">No</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Judul Buku</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Pengarang</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Tanggal Masuk</th>
            <th style="font-weight: bold; border: 1px solid #000000; background-color: #d9edf7; text-align: center;">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $data)
        <tr>
            <td style="border: 1px solid #000000; text-align: center;">{{ $loop->iteration }}</td>
            <td style="border: 1px solid #000000;">{{ $data->judul }}</td>
            <td style="border: 1px solid #000000;">{{ $data->nama_penulis }}</td>
            <td style="border: 1px solid #000000; text-align: center;">{{ $data->tanggal_masuk }}</td>
            <td style="border: 1px solid #000000; text-align: center;">{{ $data->jumlah }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
