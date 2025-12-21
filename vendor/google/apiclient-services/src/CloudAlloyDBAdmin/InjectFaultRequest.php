<?php


namespace Google\Service\CloudAlloyDBAdmin;

class InjectFaultRequest extends \Google\Model
{
  
  public const FAULT_TYPE_FAULT_TYPE_UNSPECIFIED = 'FAULT_TYPE_UNSPECIFIED';
  
  public const FAULT_TYPE_STOP_VM = 'STOP_VM';
  
  public $faultType;
  
  public $requestId;
  
  public $validateOnly;

  
  public function setFaultType($faultType)
  {
    $this->faultType = $faultType;
  }
  
  public function getFaultType()
  {
    return $this->faultType;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(InjectFaultRequest::class, 'Google_Service_CloudAlloyDBAdmin_InjectFaultRequest');
