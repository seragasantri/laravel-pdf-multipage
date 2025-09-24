<?php

namespace App\Http\Controllers;

use Mpdf\Mpdf;

class PdfController extends Controller
{
    public function generate()
    {
        // Atur default PDF (A4 portrait)
        $mpdf = new Mpdf(['format' => 'A4-P']);

        // Halaman 1 → SK (Portrait)
        $html1 = view('pdf.sk')->render();
        $mpdf->WriteHTML($html1);

        // Halaman 2 → Lampiran (Landscape)
        $mpdf->AddPage('L'); // Tambah halaman baru Landscape
        $html2 = view('pdf.lampiran', ['data' => $this->getLampiranData()])->render();
        $mpdf->WriteHTML($html2);

        // Halaman 3 → Data Tambahan (Portrait)
        $mpdf->AddPage('P'); // Tambah halaman baru Portrait
        $html3 = view('pdf.data')->render();
        $mpdf->WriteHTML($html3);

        // Halaman 4 → Invoice (Portrait)
        $mpdf->AddPage('P');
        $html4 = view('pdf.invoice', ['invoice' => $this->getInvoiceData()])->render();
        $mpdf->WriteHTML($html4);

        // Output PDF ke browser
        return $mpdf->Output('dokumen-gabungan.pdf', 'I'); // 'I' tampil di browser, 'D' = download
    }

    private function getLampiranData()
    {
        return [
            (object)['nama' => 'Budi', 'keterangan' => 'Lulus'],
            (object)['nama' => 'Siti', 'keterangan' => 'Pending'],
        ];
    }

    private function getInvoiceData()
    {
        return [
            'nomor' => 'INV-001',
            'tanggal' => date('d-m-Y'),
            'total' => 250000,
        ];
    }
}
