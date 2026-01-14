<?php

namespace App\Services\MonitorChecker;

use App\Models\Monitor;

interface MonitorCheckerInterface
{
    public function check(Monitor $monitor): CheckResult;

    public function supports(string $type): bool;
}
