<?php

namespace App\Services;

use App\Models\LetterApplication;
use App\Models\LetterTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LetterPdfService
{
    public function generate(LetterApplication $application, LetterTemplate $template): string
    {
        $html = $this->wrapHtml($this->replacePlaceholders($template->content, $application));

        $pdf = Pdf::loadHTML($html)->setPaper('a4');

        $filename = 'letters/'.$application->tracking_number.'-'.now()->format('YmdHis').'.pdf';

        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    protected function wrapHtml(string $content): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; line-height: 1.6; }
                p { margin: 0 0 8px; }
                table { width: 100%; border-collapse: collapse; }
                td, th { padding: 4px 8px; vertical-align: top; }
            </style>
        </head>
        <body>{$content}</body>
        </html>
        HTML;
    }

    protected function replacePlaceholders(string $content, LetterApplication $application): string
    {
        $application->loadMissing('letterType');

        $replacements = [
            '{{nama}}' => $application->applicant_name,
            '{{nik}}' => $application->applicant_nik,
            '{{alamat}}' => $application->applicant_address,
            '{{telepon}}' => $application->applicant_phone,
            '{{keperluan}}' => $application->purpose,
            '{{nomor_tracking}}' => $application->tracking_number,
            '{{tanggal}}' => now()->translatedFormat('d F Y'),
            '{{jenis_surat}}' => $application->letterType?->name ?? 'Surat',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }
}
