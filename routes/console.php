<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('vydio:cleanup-temp')->everyFiveMinutes();
