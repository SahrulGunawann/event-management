<?php


namespace Google\Service\Compute;

class NetworkEndpointWithHealthStatus extends \Google\Collection
{
  protected $collection_key = 'healths';
  protected $healthsType = HealthStatusForNetworkEndpoint::class;
  protected $healthsDataType = 'array';
  protected $networkEndpointType = NetworkEndpoint::class;
  protected $networkEndpointDataType = '';

  
  public function setHealths($healths)
  {
    $this->healths = $healths;
  }
  
  public function getHealths()
  {
    return $this->healths;
  }
  
  public function setNetworkEndpoint(NetworkEndpoint $networkEndpoint)
  {
    $this->networkEndpoint = $networkEndpoint;
  }
  
  public function getNetworkEndpoint()
  {
    return $this->networkEndpoint;
  }
}


class_alias(NetworkEndpointWithHealthStatus::class, 'Google_Service_Compute_NetworkEndpointWithHealthStatus');
