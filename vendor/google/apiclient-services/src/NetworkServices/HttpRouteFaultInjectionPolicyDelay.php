<?php


namespace Google\Service\NetworkServices;

class HttpRouteFaultInjectionPolicyDelay extends \Google\Model
{
  
  public $fixedDelay;
  
  public $percentage;

  
  public function setFixedDelay($fixedDelay)
  {
    $this->fixedDelay = $fixedDelay;
  }
  
  public function getFixedDelay()
  {
    return $this->fixedDelay;
  }
  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
}


class_alias(HttpRouteFaultInjectionPolicyDelay::class, 'Google_Service_NetworkServices_HttpRouteFaultInjectionPolicyDelay');
