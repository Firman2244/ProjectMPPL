<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Reservation;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Reservation::where('status', 'awaiting_payment')
        ->where('created_at', '<=', now()->subMinutes(60))
        ->update(['status' => 'cancelled']);
})->everyMinute();
