<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\AutoMigrationConfig;
use Google\Service\Config\ListLocationsResponse;
use Google\Service\Config\Location;
use Google\Service\Config\Operation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function getAutoMigrationConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAutoMigrationConfig', [$params], AutoMigrationConfig::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
  
  public function updateAutoMigrationConfig($name, AutoMigrationConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateAutoMigrationConfig', [$params], Operation::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Config_Resource_ProjectsLocations');
