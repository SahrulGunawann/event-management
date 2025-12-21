<?php


namespace Google\Service\Apigateway\Resource;

use Google\Service\Apigateway\ApigatewayListLocationsResponse;
use Google\Service\Apigateway\ApigatewayLocation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ApigatewayLocation::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ApigatewayListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Apigateway_Resource_ProjectsLocations');
