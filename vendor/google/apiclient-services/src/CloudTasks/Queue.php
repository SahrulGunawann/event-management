<?php


namespace Google\Service\CloudTasks;

class Queue extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $appEngineRoutingOverrideType = AppEngineRouting::class;
  protected $appEngineRoutingOverrideDataType = '';
  protected $httpTargetType = HttpTarget::class;
  protected $httpTargetDataType = '';
  
  public $name;
  
  public $purgeTime;
  protected $rateLimitsType = RateLimits::class;
  protected $rateLimitsDataType = '';
  protected $retryConfigType = RetryConfig::class;
  protected $retryConfigDataType = '';
  protected $stackdriverLoggingConfigType = StackdriverLoggingConfig::class;
  protected $stackdriverLoggingConfigDataType = '';
  
  public $state;

  
  public function setAppEngineRoutingOverride(AppEngineRouting $appEngineRoutingOverride)
  {
    $this->appEngineRoutingOverride = $appEngineRoutingOverride;
  }
  
  public function getAppEngineRoutingOverride()
  {
    return $this->appEngineRoutingOverride;
  }
  
  public function setHttpTarget(HttpTarget $httpTarget)
  {
    $this->httpTarget = $httpTarget;
  }
  
  public function getHttpTarget()
  {
    return $this->httpTarget;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPurgeTime($purgeTime)
  {
    $this->purgeTime = $purgeTime;
  }
  
  public function getPurgeTime()
  {
    return $this->purgeTime;
  }
  
  public function setRateLimits(RateLimits $rateLimits)
  {
    $this->rateLimits = $rateLimits;
  }
  
  public function getRateLimits()
  {
    return $this->rateLimits;
  }
  
  public function setRetryConfig(RetryConfig $retryConfig)
  {
    $this->retryConfig = $retryConfig;
  }
  
  public function getRetryConfig()
  {
    return $this->retryConfig;
  }
  
  public function setStackdriverLoggingConfig(StackdriverLoggingConfig $stackdriverLoggingConfig)
  {
    $this->stackdriverLoggingConfig = $stackdriverLoggingConfig;
  }
  
  public function getStackdriverLoggingConfig()
  {
    return $this->stackdriverLoggingConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Queue::class, 'Google_Service_CloudTasks_Queue');
