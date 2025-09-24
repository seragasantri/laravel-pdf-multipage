<h3 style="text-align:center;">Laporan Penjualan</h3>
<table border="1" width="100%" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            @foreach ($tglGroup as $tgl)
                <th>{{ $tgl }}</th>
            @endforeach
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row['nama'] }}</td>
                @php $subtotal = 0; @endphp
                @foreach ($tglGroup as $j => $tgl)
                    @php
                        $harga = $row['harga'][$offset + $j] ?? 0;
                        $subtotal += $harga;
                    @endphp
                    <td style="text-align:right;">{{ number_format($harga, 0, ',', '.') }}</td>
                @endforeach
                <td style="text-align:right;">{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
