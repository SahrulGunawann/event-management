<?php


namespace Google\Auth\Logging;

use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Psr\Log\LoggerTrait;
use Psr\Log\LogLevel;
use Stringable;


class StdOutLogger implements LoggerInterface
{
    use LoggerTrait;

    
    private array $levelMapping = [
        LogLevel::EMERGENCY => 7,
        LogLevel::ALERT => 6,
        LogLevel::CRITICAL => 5,
        LogLevel::ERROR => 4,
        LogLevel::WARNING => 3,
        LogLevel::NOTICE => 2,
        LogLevel::INFO => 1,
        LogLevel::DEBUG => 0,
    ];
    private int $level;

    
    public function __construct(string $level = LogLevel::DEBUG)
    {
        $this->level = $this->getLevelFromName($level);
    }

    
    public function log($level, string|Stringable $message, array $context = []): void
    {
        if ($this->getLevelFromName($level) < $this->level) {
            return;
        }

        print($message . "\n");
    }

    
    private function getLevelFromName(string $levelName): int
    {
        if (!array_key_exists($levelName, $this->levelMapping)) {
            throw new InvalidArgumentException('The level supplied to the Logger is not valid');
        }

        return $this->levelMapping[$levelName];
    }
}
