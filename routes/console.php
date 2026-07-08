<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// 👉 Custom Artisan command তৈরি করার জন্য
// 👉 Background task / automation চালানোর জন্য
// 👉 Cron job / schedule task define করার জন্য
// 👉 System-level operations (DB cleanup, mail send, etc.)

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
