<?php


namespace Google\Service\GKEHub;

class ServiceMeshControlPlaneManagement extends \Google\Collection
{
  
  public const IMPLEMENTATION_IMPLEMENTATION_UNSPECIFIED = 'IMPLEMENTATION_UNSPECIFIED';
  
  public const IMPLEMENTATION_ISTIOD = 'ISTIOD';
  
  public const IMPLEMENTATION_TRAFFIC_DIRECTOR = 'TRAFFIC_DIRECTOR';
  
  public const IMPLEMENTATION_UPDATING = 'UPDATING';
  
  public const STATE_LIFECYCLE_STATE_UNSPECIFIED = 'LIFECYCLE_STATE_UNSPECIFIED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_STALLED = 'STALLED';
  
  public const STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public const STATE_DEPROVISIONING = 'DEPROVISIONING';
  protected $collection_key = 'details';
  protected $detailsType = ServiceMeshStatusDetails::class;
  protected $detailsDataType = 'array';
  
  public $implementation;
  
  public $state;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setImplementation($implementation)
  {
    $this->implementation = $implementation;
  }
  
  public function getImplementation()
  {
    return $this->implementation;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ServiceMeshControlPlaneManagement::class, 'Google_Service_GKEHub_ServiceMeshControlPlaneManagement');
