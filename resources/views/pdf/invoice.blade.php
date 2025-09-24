<h2>Invoice</h2>
<p>Nomor: {{ $invoice['nomor'] }}</p>
<p>Tanggal: {{ $invoice['tanggal'] }}</p>
<p>Total: Rp {{ number_format($invoice['total'], 0, ',', '.') }}</p>
