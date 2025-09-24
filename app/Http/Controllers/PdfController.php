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


    public function laporan()
    {
        $mpdf = new Mpdf(['format' => 'A4-L']); // default landscape

        // Data contoh
        $tanggal = [
            '02-08-2025',
            '04-08-2025',
            '05-08-2025',
            '06-08-2025',
            '07-08-2025',
            '08-08-2025',
            '09-08-2025',
            '10-08-2025',
        ];

        $data = [
            ['nama' => 'Budi', 'harga' => [1000, 2000, 1500, 3000, 2500, 4000, 1800, 2200]],
            ['nama' => 'Siti', 'harga' => [1200, 2100, 1700, 2900, 2700, 4100, 1900, 2300]],
            ['nama' => 'Agus', 'harga' => [1300, 2200, 1600, 2800, 2600, 4200, 2000, 2400]],
        ];

        // Bagi tanggal per 3 kolom
        $chunkTanggal = array_chunk($tanggal, 3);

        foreach ($chunkTanggal as $index => $tglGroup) {
            if ($index > 0) {
                $mpdf->AddPage('L'); // tambah halaman baru
            }

            $html = view('pdf.lampiran-chunk', [
                'tglGroup' => $tglGroup,
                'data' => $data,
                'allTanggal' => $tanggal,
                'offset' => $index * 3
            ])->render();

            $mpdf->WriteHTML($html);
        }

        return $mpdf->Output('laporan.pdf', 'I');
    }
}
