<?php


namespace Google\Service\CloudControlsPartnerService;

class AccessApprovalRequest extends \Google\Model
{
  
  public $name;
  
  public $requestTime;
  
  public $requestedExpirationTime;
  protected $requestedReasonType = AccessReason::class;
  protected $requestedReasonDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setRequestedExpirationTime($requestedExpirationTime)
  {
    $this->requestedExpirationTime = $requestedExpirationTime;
  }
  
  public function getRequestedExpirationTime()
  {
    return $this->requestedExpirationTime;
  }
  
  public function setRequestedReason(AccessReason $requestedReason)
  {
    $this->requestedReason = $requestedReason;
  }
  
  public function getRequestedReason()
  {
    return $this->requestedReason;
  }
}


class_alias(AccessApprovalRequest::class, 'Google_Service_CloudControlsPartnerService_AccessApprovalRequest');
