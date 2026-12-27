<?php

use Illuminate\Support\Facades\Schedule;

// Tulisan bertanggal ke depan ikut terbit sendiri saat waktunya tiba.
Schedule::command('situs:terbitkan --jika-terjadwal')->hourly()->withoutOverlapping();
