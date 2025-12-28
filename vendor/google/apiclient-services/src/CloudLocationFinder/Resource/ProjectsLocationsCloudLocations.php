<?php


namespace Google\Service\CloudLocationFinder\Resource;

use Google\Service\CloudLocationFinder\CloudLocation;
use Google\Service\CloudLocationFinder\ListCloudLocationsResponse;
use Google\Service\CloudLocationFinder\SearchCloudLocationsResponse;


class ProjectsLocationsCloudLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CloudLocation::class);
  }
  
  public function listProjectsLocationsCloudLocations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCloudLocationsResponse::class);
  }
  
  public function search($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchCloudLocationsResponse::class);
  }
}


class_alias(ProjectsLocationsCloudLocations::class, 'Google_Service_CloudLocationFinder_Resource_ProjectsLocationsCloudLocations');
