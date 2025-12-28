<?php


namespace Google\Service\Datastream\Resource;

use Google\Service\Datastream\FetchStaticIpsResponse;
use Google\Service\Datastream\ListLocationsResponse;
use Google\Service\Datastream\Location;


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


class_alias(ProjectsLocations::class, 'Google_Service_Datastream_Resource_ProjectsLocations');
