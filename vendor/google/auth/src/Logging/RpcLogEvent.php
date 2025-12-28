<?php


namespace Google\Auth\Logging;


class RpcLogEvent
{
    
    public string $timestamp;

    
    public float $milliseconds;

    
    public null|string $method = null;

    
    public null|string $url = null;

    
    public null|array $headers = null;

    
    public null|string $payload = null;

    
    public null|int|string $status = null;

    
    public null|int $latency = null;

    
    public null|int $retryAttempt = null;

    
    public null|string $rpcName = null;

    
    public null|string $serviceName = null;

    
    public null|int $processId = null;

    
    public null|int $requestId = null;

    
    public function __construct(null|float $startTime = null)
    {
        $this->timestamp = date(DATE_RFC3339);

        
        $this->milliseconds = round(microtime(true) * 1000);

        if ($startTime) {
            $this->latency = (int) round($this->milliseconds - $startTime);
        }
    }
}
