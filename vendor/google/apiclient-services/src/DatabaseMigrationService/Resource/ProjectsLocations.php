<?php


namespace Google\Service\DatabaseMigrationService\Resource;

use Google\Service\DatabaseMigrationService\FetchStaticIpsResponse;
use Google\Service\DatabaseMigrationService\ListLocationsResponse;
use Google\Service\DatabaseMigrationService\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function fetchStaticIps($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('fetchStaticIps', [$params], FetchStaticIpsResponse::class);
  }
  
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


class_alias(ProjectsLocations::class, 'Google_Service_DatabaseMigrationService_Resource_ProjectsLocations');
