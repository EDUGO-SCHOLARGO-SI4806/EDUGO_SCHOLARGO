<?php

namespace App\Services;

use App\Models\ScholarshipApplication;

class ApplicationReceiptPdf
{
    public function generate(ScholarshipApplication $application): string
    {
        $data = $application->applicant_data ?? [];
        $lines = [
            ['Bukti Pendaftaran Beasiswa', 20],
            ['ScholarGO', 12],
            ['', 12],
            ['Nomor pendaftaran: SG-' . str_pad((string) $application->id, 6, '0', STR_PAD_LEFT), 12],
            ['Beasiswa: ' . $application->scholarship->name, 12],
            ['Penyelenggara: ' . ($application->scholarship->organizer ?? '-'), 12],
            ['Nama: ' . ($data['name'] ?? '-'), 12],
            ['NIM: ' . ($data['nim'] ?? '-'), 12],
            ['Kampus: ' . ($data['kampus'] ?? '-'), 12],
            ['Tanggal kirim: ' . $application->submitted_at->format('d-m-Y H:i'), 12],
            ['Status: Terkirim', 12],
            ['', 12],
            ['Bukti ini dibuat oleh sistem ScholarGO.', 10],
        ];

        $content = "0.02 0.45 0.34 rg 0 780 595 62 re f\n";
        $y = 745;
        foreach ($lines as [$line, $size]) {
            $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $line);
            foreach (explode("\n", wordwrap($encoded === false ? '' : $encoded, 76, "\n", true)) as $part) {
                $escaped = str_replace(['\\', '(', ')', "\r"], ['\\\\', '\\(', '\\)', ''], $part);
                $content .= "BT /F1 {$size} Tf 0.12 0.17 0.22 rg 48 {$y} Td ({$escaped}) Tj ET\n";
                $y -= $size + 11;
            }
        }

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Length ' . strlen($content) . ">>\nstream\n" . $content . 'endstream',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n{$object}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . count($offsets) . "\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf . 'trailer << /Size ' . count($offsets) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
