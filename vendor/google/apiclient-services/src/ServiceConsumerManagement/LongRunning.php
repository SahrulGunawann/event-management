<?php


namespace Google\Service\ServiceConsumerManagement;

class LongRunning extends \Google\Model
{
  
  public $initialPollDelay;
  
  public $maxPollDelay;
  
  public $pollDelayMultiplier;
  
  public $totalPollTimeout;

  
  public function setInitialPollDelay($initialPollDelay)
  {
    $this->initialPollDelay = $initialPollDelay;
  }
  
  public function getInitialPollDelay()
  {
    return $this->initialPollDelay;
  }
  
  public function setMaxPollDelay($maxPollDelay)
  {
    $this->maxPollDelay = $maxPollDelay;
  }
  
  public function getMaxPollDelay()
  {
    return $this->maxPollDelay;
  }
  
  public function setPollDelayMultiplier($pollDelayMultiplier)
  {
    $this->pollDelayMultiplier = $pollDelayMultiplier;
  }
  
  public function getPollDelayMultiplier()
  {
    return $this->pollDelayMultiplier;
  }
  
  public function setTotalPollTimeout($totalPollTimeout)
  {
    $this->totalPollTimeout = $totalPollTimeout;
  }
  
  public function getTotalPollTimeout()
  {
    return $this->totalPollTimeout;
  }
}


class_alias(LongRunning::class, 'Google_Service_ServiceConsumerManagement_LongRunning');
