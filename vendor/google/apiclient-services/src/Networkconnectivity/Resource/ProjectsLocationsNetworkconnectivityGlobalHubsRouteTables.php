<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\ListRouteTablesResponse;
use Google\Service\Networkconnectivity\RouteTable;


class ProjectsLocationsNetworkconnectivityGlobalHubsRouteTables extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RouteTable::class);
  }
  
  public function listProjectsLocationsNetworkconnectivityGlobalHubsRouteTables($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRouteTablesResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkconnectivityGlobalHubsRouteTables::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsNetworkconnectivityGlobalHubsRouteTables');
