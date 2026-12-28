<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('monitoring:remind')->dailyAt('07:00')->timezone('Asia/Jakarta');
