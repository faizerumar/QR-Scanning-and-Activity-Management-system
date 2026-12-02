<?php

namespace App\Console\Commands;

use App\Services\DivisionPdfService;
use Illuminate\Console\Command;
use Throwable;

class GenerateDivisionPdfs extends Command
{
    protected $signature = 'division-pdfs:generate';

    protected $description = 'Generate one A4 QR-code PDF for each division';

    public function handle(DivisionPdfService $pdfService): int
    {
        $this->info('Starting division PDF generation...');

        try {
            $files = $pdfService->generateAll();

            $this->newLine();

            foreach ($files as $file) {
                $this->info('Generated: ' . $file);
            }

            $this->newLine();

            $this->info('Total PDFs generated: ' . count($files));

            $this->info(
                'PDF files are saved in storage/app/public/division-pdfs/'
            );

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('PDF generation failed.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}