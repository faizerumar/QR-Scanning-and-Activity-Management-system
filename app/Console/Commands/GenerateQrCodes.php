<?php

namespace App\Console\Commands;

use App\Models\Child;
use App\Services\QrCodeService;
use Illuminate\Console\Command;
use Throwable;

class GenerateQrCodes extends Command
{
    protected $signature = 'qrcodes:generate';

    protected $description = 'Generate QR codes for all registered children';

    public function handle(QrCodeService $qrCodeService): int
    {
        $this->info('Starting QR code generation...');

        $generated = 0;
        $failed = 0;

        Child::query()
            ->orderBy('id')
            ->chunkById(50, function ($children) use (
                $qrCodeService,
                &$generated,
                &$failed
            ) {
                foreach ($children as $child) {
                    try {
                        $qrCodeService->generateForChild($child);

                        $generated++;

                        $this->line(
                            "Generated: {$child->qr_code}"
                        );
                    } catch (Throwable $exception) {
                        $failed++;

                        $this->error(
                            "Failed: {$child->qr_code} - " .
                            $exception->getMessage()
                        );
                    }
                }
            });

        $this->newLine();

        $this->info("Successfully generated: {$generated}");
        $this->info("Failed: {$failed}");

        if ($failed > 0) {
            return self::FAILURE;
        }

        $this->info('QR code generation completed!');

        return self::SUCCESS;
    }
}