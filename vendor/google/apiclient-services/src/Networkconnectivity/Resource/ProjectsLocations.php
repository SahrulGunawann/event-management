<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\CheckConsumerConfigRequest;
use Google\Service\Networkconnectivity\CheckConsumerConfigResponse;
use Google\Service\Networkconnectivity\ListLocationsResponse;
use Google\Service\Networkconnectivity\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function checkConsumerConfig($location, CheckConsumerConfigRequest $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('checkConsumerConfig', [$params], CheckConsumerConfigResponse::class);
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


class_alias(ProjectsLocations::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocations');
