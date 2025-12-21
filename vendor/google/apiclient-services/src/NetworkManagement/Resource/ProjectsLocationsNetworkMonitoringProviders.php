<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListNetworkMonitoringProvidersResponse;
use Google\Service\NetworkManagement\NetworkMonitoringProvider;
use Google\Service\NetworkManagement\Operation;


class ProjectsLocationsNetworkMonitoringProviders extends \Google\Service\Resource
{
  
  public function create($parent, NetworkMonitoringProvider $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkMonitoringProvider::class);
  }
  
  public function listProjectsLocationsNetworkMonitoringProviders($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNetworkMonitoringProvidersResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkMonitoringProviders::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkMonitoringProviders');
