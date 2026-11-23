<?php

require __DIR__ . '/../../vendor/autoload.php';

$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

require_once __DIR__ . '/WhatsAppCatalogSeeder.php';

(new \Database\Seeders\WhatsAppCatalogSeeder())->run();
\App\Models\SiteMedia::syncExistingPublicImages(true);

\Illuminate\Support\Facades\Artisan::call('view:clear');
\Illuminate\Support\Facades\Artisan::call('cache:clear');
\Illuminate\Support\Facades\Artisan::call('route:clear');
