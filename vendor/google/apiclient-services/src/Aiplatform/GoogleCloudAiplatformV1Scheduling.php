<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Scheduling extends \Google\Model
{
  
  public const STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  
  public const STRATEGY_ON_DEMAND = 'ON_DEMAND';
  
  public const STRATEGY_LOW_COST = 'LOW_COST';
  
  public const STRATEGY_STANDARD = 'STANDARD';
  
  public const STRATEGY_SPOT = 'SPOT';
  
  public const STRATEGY_FLEX_START = 'FLEX_START';
  
  public $disableRetries;
  
  public $maxWaitDuration;
  
  public $restartJobOnWorkerRestart;
  
  public $strategy;
  
  public $timeout;

  
  public function setDisableRetries($disableRetries)
  {
    $this->disableRetries = $disableRetries;
  }
  
  public function getDisableRetries()
  {
    return $this->disableRetries;
  }
  
  public function setMaxWaitDuration($maxWaitDuration)
  {
    $this->maxWaitDuration = $maxWaitDuration;
  }
  
  public function getMaxWaitDuration()
  {
    return $this->maxWaitDuration;
  }
  
  public function setRestartJobOnWorkerRestart($restartJobOnWorkerRestart)
  {
    $this->restartJobOnWorkerRestart = $restartJobOnWorkerRestart;
  }
  
  public function getRestartJobOnWorkerRestart()
  {
    return $this->restartJobOnWorkerRestart;
  }
  
  public function setStrategy($strategy)
  {
    $this->strategy = $strategy;
  }
  
  public function getStrategy()
  {
    return $this->strategy;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(GoogleCloudAiplatformV1Scheduling::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Scheduling');
