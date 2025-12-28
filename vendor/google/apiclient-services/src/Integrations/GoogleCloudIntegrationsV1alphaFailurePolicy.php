<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaFailurePolicy extends \Google\Model
{
  
  public const RETRY_STRATEGY_RETRY_STRATEGY_UNSPECIFIED = 'RETRY_STRATEGY_UNSPECIFIED';
  
  public const RETRY_STRATEGY_IGNORE = 'IGNORE';
  
  public const RETRY_STRATEGY_NONE = 'NONE';
  
  public const RETRY_STRATEGY_FATAL = 'FATAL';
  
  public const RETRY_STRATEGY_FIXED_INTERVAL = 'FIXED_INTERVAL';
  
  public const RETRY_STRATEGY_LINEAR_BACKOFF = 'LINEAR_BACKOFF';
  
  public const RETRY_STRATEGY_EXPONENTIAL_BACKOFF = 'EXPONENTIAL_BACKOFF';
  
  public const RETRY_STRATEGY_RESTART_INTEGRATION_WITH_BACKOFF = 'RESTART_INTEGRATION_WITH_BACKOFF';
  
  public $condition;
  
  public $intervalTime;
  
  public $maxRetries;
  
  public $retryStrategy;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setIntervalTime($intervalTime)
  {
    $this->intervalTime = $intervalTime;
  }
  
  public function getIntervalTime()
  {
    return $this->intervalTime;
  }
  
  public function setMaxRetries($maxRetries)
  {
    $this->maxRetries = $maxRetries;
  }
  
  public function getMaxRetries()
  {
    return $this->maxRetries;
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


class_alias(GoogleCloudIntegrationsV1alphaFailurePolicy::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaFailurePolicy');
