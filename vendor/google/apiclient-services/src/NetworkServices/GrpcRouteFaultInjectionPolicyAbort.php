<?php


namespace Google\Service\NetworkServices;

class GrpcRouteFaultInjectionPolicyAbort extends \Google\Model
{
  
  public $httpStatus;
  
  public $percentage;

  
  public function setHttpStatus($httpStatus)
  {
    $this->httpStatus = $httpStatus;
  }
  
  public function getHttpStatus()
  {
    return $this->httpStatus;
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


class_alias(GrpcRouteFaultInjectionPolicyAbort::class, 'Google_Service_NetworkServices_GrpcRouteFaultInjectionPolicyAbort');
