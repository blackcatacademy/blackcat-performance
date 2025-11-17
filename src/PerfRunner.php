<?php
declare(strict_types=1);

namespace BlackCat\Performance;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class PerfRunner
{
    public function __construct(private readonly ?LoggerInterface $logger = null)
    {
    }

    public function run(string $scenarioPath): array
    {
        $start = microtime(true);
        $cmd = ['php', __DIR__ . '/../../blackcat-simulator/bin/simulate', $scenarioPath];
        $process = proc_open($cmd, [0 => STDIN, 1 => STDOUT, 2 => STDERR], $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException('Unable to start simulator.');
        }
        $code = proc_close($process) ?? 0;
        if ($code !== 0) {
            throw new \RuntimeException("Simulator exited with {$code}");
        }
        $duration = microtime(true) - $start;
        $this->logger()?->info('perf-runner.completed', ['scenario' => $scenarioPath, 'duration' => $duration]);
        return ['scenario' => $scenarioPath, 'duration' => $duration];
    }

    private function logger(): LoggerInterface
    {
        return $this->logger ?? new NullLogger();
    }
}
