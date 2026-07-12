<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use PhpOffice\PhpWord\IOFactory;
use RuntimeException;

class LetterTemplateImporter
{
    public function importFromDocx(UploadedFile $file): string
    {
        $path = $file->getRealPath();

        if (! $path) {
            throw new RuntimeException('Berkas DOCX tidak valid.');
        }

        $phpWord = IOFactory::load($path);
        $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');

        ob_start();
        $htmlWriter->save('php://output');
        $html = (string) ob_get_clean();

        if (trim(strip_tags($html)) === '') {
            throw new RuntimeException('Berkas DOCX tidak berisi konten yang dapat diimpor.');
        }

        return $html;
    }
}
