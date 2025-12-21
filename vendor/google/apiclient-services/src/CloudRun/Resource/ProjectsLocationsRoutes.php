<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListRoutesResponse;
use Google\Service\CloudRun\Route;


class ProjectsLocationsRoutes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Route::class);
  }
  
  public function listProjectsLocationsRoutes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRoutesResponse::class);
  }
}


class_alias(ProjectsLocationsRoutes::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsRoutes');
