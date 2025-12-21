<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListWebPathsResponse;
use Google\Service\NetworkManagement\WebPath;


class ProjectsLocationsNetworkMonitoringProvidersWebPaths extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WebPath::class);
  }
  
  public function listProjectsLocationsNetworkMonitoringProvidersWebPaths($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWebPathsResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkMonitoringProvidersWebPaths::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkMonitoringProvidersWebPaths');
