<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCustomerManagerLink extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_INACTIVE = 'INACTIVE';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_REFUSED = 'REFUSED';
  
  public const STATUS_CANCELED = 'CANCELED';
  
  public $managerCustomer;
  
  public $managerLinkId;
  
  public $resourceName;
  
  public $startTime;
  
  public $status;

  
  public function setManagerCustomer($managerCustomer)
  {
    $this->managerCustomer = $managerCustomer;
  }
  
  public function getManagerCustomer()
  {
    return $this->managerCustomer;
  }
  
  public function setManagerLinkId($managerLinkId)
  {
    $this->managerLinkId = $managerLinkId;
  }
  
  public function getManagerLinkId()
  {
    return $this->managerLinkId;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCustomerManagerLink::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCustomerManagerLink');
