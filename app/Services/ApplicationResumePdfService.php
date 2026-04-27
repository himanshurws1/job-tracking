<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationResumePdfService
{
    public function store(Application $application): string
    {
        $content = $this->buildPdf($application);
        $path = $application->generatedResumePath();

        Storage::disk('public')->put($path, $content);

        return $path;
    }

    private function buildPdf(Application $application): string
    {
        $lines = $this->buildLines($application);
        $pages = array_chunk($lines, 42);
        $objects = [];

        $objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[] = "<< /Type /Pages /Kids [".$this->pageReferences(count($pages))."] /Count ".count($pages)." >>";

        $pageObjectNumbers = [];
        $contentObjectNumbers = [];
        $nextObjectNumber = 3;

        foreach ($pages as $_page) {
            $pageObjectNumbers[] = $nextObjectNumber++;
            $contentObjectNumbers[] = $nextObjectNumber++;
        }

        $fontObjectNumber = $nextObjectNumber++;

        foreach ($pages as $index => $pageLines) {
            $contentStream = $this->contentStream($pageLines);
            $objects[$pageObjectNumbers[$index] - 1] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontObjectNumber} 0 R >> >> /Contents {$contentObjectNumbers[$index]} 0 R >>";
            $objects[$contentObjectNumbers[$index] - 1] = "<< /Length ".strlen($contentStream)." >>\nstream\n{$contentStream}\nendstream";
        }

        $objects[$fontObjectNumber - 1] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";

        return $this->assemblePdf($objects);
    }

    private function buildLines(Application $application): array
    {
        $header = [
            (string) optional($application->user)->name,
            (string) ($application->jobListing?->title ? 'Applied Role: '.$application->jobListing->title : ''),
            (string) ($application->jobListing?->company ? 'Company: '.$application->jobListing->company : ''),
            '',
            'Polished Resume',
            '',
        ];

        $resumeLines = preg_split("/\r\n|\n|\r/", (string) $application->tailored_resume) ?: [];
        $wrapped = [];

        foreach (array_merge($header, $resumeLines) as $line) {
            $wrappedLines = $this->wrapLine($line);

            foreach ($wrappedLines as $wrappedLine) {
                $wrapped[] = $wrappedLine;
            }
        }

        return $wrapped;
    }

    private function wrapLine(string $line): array
    {
        $normalized = trim(Str::of($line)->replace("\t", '    ')->value());

        if ($normalized === '') {
            return [''];
        }

        $words = preg_split('/\s+/', $normalized) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;

            if (mb_strlen($candidate) <= 88) {
                $current = $candidate;
                continue;
            }

            if ($current !== '') {
                $lines[] = $current;
                $current = $word;
                continue;
            }

            $lines[] = mb_substr($word, 0, 88);
            $current = mb_substr($word, 88);
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function pageReferences(int $pageCount): string
    {
        $refs = [];
        $objectNumber = 3;

        for ($i = 0; $i < $pageCount; $i++) {
            $refs[] = $objectNumber.' 0 R';
            $objectNumber += 2;
        }

        return implode(' ', $refs);
    }

    private function contentStream(array $lines): string
    {
        $stream = "BT\n/F1 11 Tf\n14 TL\n50 790 Td\n";

        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $stream .= "T*\n";
            }

            $stream .= '('.$this->escapePdfText($line).") Tj\n";
        }

        return $stream."ET";
    }

    private function escapePdfText(string $value): string
    {
        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            Str::ascii($value),
        );
    }

    private function assemblePdf(array $objects): string
    {
        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $objectBody) {
            $offsets[] = strlen($pdf);
            $objectNumber = $index + 1;
            $pdf .= "{$objectNumber} 0 obj\n{$objectBody}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$i])."\n";
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
