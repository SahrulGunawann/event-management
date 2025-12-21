<?php


namespace Google\Service\GKEHub;

class ServiceMeshStatusDetails extends \Google\Model
{
  
  public $code;
  
  public $details;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(ServiceMeshStatusDetails::class, 'Google_Service_GKEHub_ServiceMeshStatusDetails');
