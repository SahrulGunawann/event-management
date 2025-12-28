<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupsListEndpointsRequest extends \Google\Model
{
  
  public const HEALTH_STATUS_SHOW = 'SHOW';
  
  public const HEALTH_STATUS_SKIP = 'SKIP';
  
  public $healthStatus;

  
  public function setHealthStatus($healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
}


class_alias(NetworkEndpointGroupsListEndpointsRequest::class, 'Google_Service_Compute_NetworkEndpointGroupsListEndpointsRequest');
