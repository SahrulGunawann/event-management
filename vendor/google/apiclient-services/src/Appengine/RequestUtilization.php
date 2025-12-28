<?php


namespace Google\Service\Appengine;

class RequestUtilization extends \Google\Model
{
  
  public $targetConcurrentRequests;
  
  public $targetRequestCountPerSecond;

  
  public function setTargetConcurrentRequests($targetConcurrentRequests)
  {
    $this->targetConcurrentRequests = $targetConcurrentRequests;
  }
  
  public function getTargetConcurrentRequests()
  {
    return $this->targetConcurrentRequests;
  }
  
  public function setTargetRequestCountPerSecond($targetRequestCountPerSecond)
  {
    $this->targetRequestCountPerSecond = $targetRequestCountPerSecond;
  }
  
  public function getTargetRequestCountPerSecond()
  {
    return $this->targetRequestCountPerSecond;
  }
}


class_alias(RequestUtilization::class, 'Google_Service_Appengine_RequestUtilization');
