<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('attempts:abandon-expired')->everyFiveMinutes();
