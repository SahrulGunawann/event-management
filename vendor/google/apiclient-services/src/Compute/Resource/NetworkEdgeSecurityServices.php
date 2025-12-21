<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NetworkEdgeSecurityService;
use Google\Service\Compute\NetworkEdgeSecurityServiceAggregatedList;
use Google\Service\Compute\Operation;


class NetworkEdgeSecurityServices extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], NetworkEdgeSecurityServiceAggregatedList::class);
  }
  
  public function delete($project, $region, $networkEdgeSecurityService, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEdgeSecurityService' => $networkEdgeSecurityService];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $networkEdgeSecurityService, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEdgeSecurityService' => $networkEdgeSecurityService];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkEdgeSecurityService::class);
  }
  
  public function insert($project, $region, NetworkEdgeSecurityService $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function patch($project, $region, $networkEdgeSecurityService, NetworkEdgeSecurityService $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'networkEdgeSecurityService' => $networkEdgeSecurityService, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(NetworkEdgeSecurityServices::class, 'Google_Service_Compute_Resource_NetworkEdgeSecurityServices');
