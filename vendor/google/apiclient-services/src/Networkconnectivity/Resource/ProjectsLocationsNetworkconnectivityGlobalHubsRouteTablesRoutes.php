<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\ListRoutesResponse;
use Google\Service\Networkconnectivity\Route;


class ProjectsLocationsNetworkconnectivityGlobalHubsRouteTablesRoutes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Route::class);
  }
  
  public function listProjectsLocationsNetworkconnectivityGlobalHubsRouteTablesRoutes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRoutesResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkconnectivityGlobalHubsRouteTablesRoutes::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsNetworkconnectivityGlobalHubsRouteTablesRoutes');
