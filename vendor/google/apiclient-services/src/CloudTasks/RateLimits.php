<?php


namespace Google\Service\CloudTasks;

class RateLimits extends \Google\Model
{
  
  public $maxBurstSize;
  
  public $maxConcurrentDispatches;
  
  public $maxDispatchesPerSecond;

  
  public function setMaxBurstSize($maxBurstSize)
  {
    $this->maxBurstSize = $maxBurstSize;
  }
  
  public function getMaxBurstSize()
  {
    return $this->maxBurstSize;
  }
  
  public function setMaxConcurrentDispatches($maxConcurrentDispatches)
  {
    $this->maxConcurrentDispatches = $maxConcurrentDispatches;
  }
  
  public function getMaxConcurrentDispatches()
  {
    return $this->maxConcurrentDispatches;
  }
  public function setMaxDispatchesPerSecond($maxDispatchesPerSecond)
  {
    $this->maxDispatchesPerSecond = $maxDispatchesPerSecond;
  }
  public function getMaxDispatchesPerSecond()
  {
    return $this->maxDispatchesPerSecond;
  }
}


class_alias(RateLimits::class, 'Google_Service_CloudTasks_RateLimits');
