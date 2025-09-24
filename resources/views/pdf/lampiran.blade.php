<h3 style="text-align:center;">Lampiran Data</h3>
<table border="1" width="100%" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->keterangan }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
