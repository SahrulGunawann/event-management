<?php


namespace Google\Service\CloudFilestore\Resource;

use Google\Service\CloudFilestore\ListLocationsResponse;
use Google\Service\CloudFilestore\Location;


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


class_alias(ProjectsLocations::class, 'Google_Service_CloudFilestore_Resource_ProjectsLocations');
