<?php


namespace Google\Service\NetworkServices;

class GrpcRouteFaultInjectionPolicy extends \Google\Model
{
  protected $abortType = GrpcRouteFaultInjectionPolicyAbort::class;
  protected $abortDataType = '';
  protected $delayType = GrpcRouteFaultInjectionPolicyDelay::class;
  protected $delayDataType = '';

  
  public function setAbort(GrpcRouteFaultInjectionPolicyAbort $abort)
  {
    $this->abort = $abort;
  }
  
  public function getAbort()
  {
    return $this->abort;
  }
  
  public function setDelay(GrpcRouteFaultInjectionPolicyDelay $delay)
  {
    $this->delay = $delay;
  }
  
  public function getDelay()
  {
    return $this->delay;
  }
}


class_alias(GrpcRouteFaultInjectionPolicy::class, 'Google_Service_NetworkServices_GrpcRouteFaultInjectionPolicy');
