<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NetworkEndpointGroup;
use Google\Service\Compute\NetworkEndpointGroupList;
use Google\Service\Compute\NetworkEndpointGroupsListNetworkEndpoints;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionNetworkEndpointGroupsAttachEndpointsRequest;
use Google\Service\Compute\RegionNetworkEndpointGroupsDetachEndpointsRequest;


class RegionNetworkEndpointGroups extends \Google\Service\Resource
{
  
  public function attachNetworkEndpoints($project, $region, $networkEndpointGroup, RegionNetworkEndpointGroupsAttachEndpointsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEndpointGroup' => $networkEndpointGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('attachNetworkEndpoints', [$params], Operation::class);
  }
  
  public function delete($project, $region, $networkEndpointGroup, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEndpointGroup' => $networkEndpointGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function detachNetworkEndpoints($project, $region, $networkEndpointGroup, RegionNetworkEndpointGroupsDetachEndpointsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEndpointGroup' => $networkEndpointGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('detachNetworkEndpoints', [$params], Operation::class);
  }
  
  public function get($project, $region, $networkEndpointGroup, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEndpointGroup' => $networkEndpointGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkEndpointGroup::class);
  }
  
  public function insert($project, $region, NetworkEndpointGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionNetworkEndpointGroups($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NetworkEndpointGroupList::class);
  }
  
  public function listNetworkEndpoints($project, $region, $networkEndpointGroup, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEndpointGroup' => $networkEndpointGroup];
    $params = array_merge($params, $optParams);
    return $this->call('listNetworkEndpoints', [$params], NetworkEndpointGroupsListNetworkEndpoints::class);
  }
}


class_alias(RegionNetworkEndpointGroups::class, 'Google_Service_Compute_Resource_RegionNetworkEndpointGroups');
