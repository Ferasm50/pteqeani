<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

\App\Models\InstructorBalance::query()->delete();
\App\Models\WalletTransaction::query()->delete();

echo "Rebuilding wallet from existing sales...\n";

$walletService = app(\App\Services\WalletService::class);
$sales = \App\Models\CourseSale::all();
$count = 0;

foreach ($sales as $sale) {
    try {
        $walletService->recordSale($sale);
        $count++;
    } catch (\Exception $e) {
        echo "Error on sale {$sale->id}: " . $e->getMessage() . "\n";
    }
}

echo "Successfully rebuilt $count wallet records!\n";
