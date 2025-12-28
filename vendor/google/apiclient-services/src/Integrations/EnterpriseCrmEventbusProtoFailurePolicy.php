<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoFailurePolicy extends \Google\Model
{
  public const RETRY_STRATEGY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const RETRY_STRATEGY_IGNORE = 'IGNORE';
  
  public const RETRY_STRATEGY_NONE = 'NONE';
  
  public const RETRY_STRATEGY_FATAL = 'FATAL';
  
  public const RETRY_STRATEGY_FIXED_INTERVAL = 'FIXED_INTERVAL';
  
  public const RETRY_STRATEGY_LINEAR_BACKOFF = 'LINEAR_BACKOFF';
  
  public const RETRY_STRATEGY_EXPONENTIAL_BACKOFF = 'EXPONENTIAL_BACKOFF';
  
  public const RETRY_STRATEGY_RESTART_WORKFLOW_WITH_BACKOFF = 'RESTART_WORKFLOW_WITH_BACKOFF';
  
  public $intervalInSeconds;
  
  public $maxNumRetries;
  
  public $retryCondition;
  
  public $retryStrategy;

  
  public function setIntervalInSeconds($intervalInSeconds)
  {
    $this->intervalInSeconds = $intervalInSeconds;
  }
  
  public function getIntervalInSeconds()
  {
    return $this->intervalInSeconds;
  }
  
  public function setMaxNumRetries($maxNumRetries)
  {
    $this->maxNumRetries = $maxNumRetries;
  }
  
  public function getMaxNumRetries()
  {
    return $this->maxNumRetries;
  }
  
  public function setRetryCondition($retryCondition)
  {
    $this->retryCondition = $retryCondition;
  }
  
  public function getRetryCondition()
  {
    return $this->retryCondition;
  }
  
  public function setRetryStrategy($retryStrategy)
  {
    $this->retryStrategy = $retryStrategy;
  }
  
  public function getRetryStrategy()
  {
    return $this->retryStrategy;
  }
}


class_alias(EnterpriseCrmEventbusProtoFailurePolicy::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoFailurePolicy');
