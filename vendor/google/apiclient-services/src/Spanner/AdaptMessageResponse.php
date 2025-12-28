<?php


namespace Google\Service\Spanner;

class AdaptMessageResponse extends \Google\Model
{
  
  public $last;
  
  public $payload;
  
  public $stateUpdates;

  
  public function setLast($last)
  {
    $this->last = $last;
  }
  
  public function getLast()
  {
    return $this->last;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setStateUpdates($stateUpdates)
  {
    $this->stateUpdates = $stateUpdates;
  }
  
  public function getStateUpdates()
  {
    return $this->stateUpdates;
  }
}


class_alias(AdaptMessageResponse::class, 'Google_Service_Spanner_AdaptMessageResponse');
