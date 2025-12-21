<?php


namespace Google\Service\Compute;

class RegionNetworkEndpointGroupsAttachEndpointsRequest extends \Google\Collection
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


class_alias(RegionNetworkEndpointGroupsAttachEndpointsRequest::class, 'Google_Service_Compute_RegionNetworkEndpointGroupsAttachEndpointsRequest');
