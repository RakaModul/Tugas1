<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about-spk', function () {
    $this->info('SPK Beasiswa Cerdas Humanis - MOORA');
});
