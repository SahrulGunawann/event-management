<?php


namespace Google\Service\DeveloperConnect\Resource;

use Google\Service\DeveloperConnect\ListLocationsResponse;
use Google\Service\DeveloperConnect\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_DeveloperConnect_Resource_ProjectsLocations');
