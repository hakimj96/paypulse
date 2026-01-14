<?php

namespace App\Services\MonitorChecker;

use App\Models\Monitor;

class MonitorCheckerManager
{
    protected array $checkers = [];

    public function __construct()
    {
        $this->registerCheckers();
    }

    protected function registerCheckers(): void
    {
        $this->checkers = [
            new HttpChecker(),
            new SslChecker(),
            // Add more checkers here as needed:
            // new TcpChecker(),
            // new PingChecker(),
            // new DnsChecker(),
        ];
    }

    public function check(Monitor $monitor): CheckResult
    {
        $checker = $this->getCheckerFor($monitor->type);

        if (!$checker) {
            return CheckResult::down(
                errorType: 'unsupported_type',
                errorMessage: "Monitor type '{$monitor->type}' is not supported"
            );
        }

        return $checker->check($monitor);
    }

    protected function getCheckerFor(string $type): ?MonitorCheckerInterface
    {
        foreach ($this->checkers as $checker) {
            if ($checker->supports($type)) {
                return $checker;
            }
        }

        return null;
    }

    public function getSupportedTypes(): array
    {
        $types = [];

        foreach ($this->checkers as $checker) {
            $reflection = new \ReflectionClass($checker);
            $name = str_replace('Checker', '', $reflection->getShortName());
            $types[] = strtolower($name);
        }

        return $types;
    }
}
