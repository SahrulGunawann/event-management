<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\DnsBindPermission;
use Google\Service\VMwareEngine\ListLocationsResponse;
use Google\Service\VMwareEngine\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function getDnsBindPermission($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getDnsBindPermission', [$params], DnsBindPermission::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocations');
