<?php


namespace Google\Service\NetworkServices;

class HttpRouteFaultInjectionPolicy extends \Google\Model
{
  protected $abortType = HttpRouteFaultInjectionPolicyAbort::class;
  protected $abortDataType = '';
  protected $delayType = HttpRouteFaultInjectionPolicyDelay::class;
  protected $delayDataType = '';

  
  public function setAbort(HttpRouteFaultInjectionPolicyAbort $abort)
  {
    $this->abort = $abort;
  }
  
  public function getAbort()
  {
    return $this->abort;
  }
  
  public function setDelay(HttpRouteFaultInjectionPolicyDelay $delay)
  {
    $this->delay = $delay;
  }
  
  public function getDelay()
  {
    return $this->delay;
  }
}


class_alias(HttpRouteFaultInjectionPolicy::class, 'Google_Service_NetworkServices_HttpRouteFaultInjectionPolicy');
