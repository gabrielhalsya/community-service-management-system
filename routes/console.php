<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:community', function () {
    $this->info('Community Service Management System');
    $this->line('Laravel administration application with a Rust analytics service.');
})->purpose('Display application information');
