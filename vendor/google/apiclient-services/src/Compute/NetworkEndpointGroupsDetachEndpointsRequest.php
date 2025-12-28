<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupsDetachEndpointsRequest extends \Google\Collection
{
  protected $collection_key = 'networkEndpoints';
  protected $networkEndpointsType = NetworkEndpoint::class;
  protected $networkEndpointsDataType = 'array';

  
  public function setNetworkEndpoints($networkEndpoints)
  {
    $this->networkEndpoints = $networkEndpoints;
  }
  
  public function getNetworkEndpoints()
  {
    return $this->networkEndpoints;
  }
}


class_alias(NetworkEndpointGroupsDetachEndpointsRequest::class, 'Google_Service_Compute_NetworkEndpointGroupsDetachEndpointsRequest');
