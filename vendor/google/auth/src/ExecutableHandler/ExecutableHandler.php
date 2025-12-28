<?php

namespace Google\Auth\ExecutableHandler;

use RuntimeException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class ExecutableHandler
{
    private const DEFAULT_EXECUTABLE_TIMEOUT_MILLIS = 30 * 1000;

    private int $timeoutMs;

    
    private array $env = [];

    private ?string $output = null;

    
    public function __construct(
        array $env = [],
        int $timeoutMs = self::DEFAULT_EXECUTABLE_TIMEOUT_MILLIS,
    ) {
        if (!class_exists(Process::class)) {
            throw new RuntimeException(sprintf(
                'The "symfony/process" package is required to use %s.',
                self::class
            ));
        }
        $this->env = $env;
        $this->timeoutMs = $timeoutMs;
    }

    
    public function __invoke(string $command): int
    {
        $process = Process::fromShellCommandline(
            $command,
            null,
            $this->env,
            null,
            ($this->timeoutMs / 1000)
        );

        try {
            $process->run();
        } catch (ProcessTimedOutException $e) {
            throw new ExecutableResponseError(
                'The executable failed to finish within the timeout specified.',
                'TIMEOUT_EXCEEDED'
            );
        }

        $this->output = $process->getOutput() . $process->getErrorOutput();

        return $process->getExitCode();
    }

    public function getOutput(): ?string
    {
        return $this->output;
    }
}
