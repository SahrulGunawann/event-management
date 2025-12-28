<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListNetworkPathsResponse;
use Google\Service\NetworkManagement\NetworkPath;


class ProjectsLocationsNetworkMonitoringProvidersNetworkPaths extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkPath::class);
  }
  
  public function listProjectsLocationsNetworkMonitoringProvidersNetworkPaths($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNetworkPathsResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkMonitoringProvidersNetworkPaths::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkMonitoringProvidersNetworkPaths');
