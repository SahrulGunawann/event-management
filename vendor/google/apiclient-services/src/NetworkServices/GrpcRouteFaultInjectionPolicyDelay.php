<?php


namespace Google\Service\NetworkServices;

class GrpcRouteFaultInjectionPolicyDelay extends \Google\Model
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


class_alias(GrpcRouteFaultInjectionPolicyDelay::class, 'Google_Service_NetworkServices_GrpcRouteFaultInjectionPolicyDelay');
