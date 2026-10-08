<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('school:purge-enquiries --force')->dailyAt('02:00')->withoutOverlapping();
