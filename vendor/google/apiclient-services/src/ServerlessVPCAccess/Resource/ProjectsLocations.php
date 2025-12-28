<?php


namespace Google\Service\ServerlessVPCAccess\Resource;

use Google\Service\ServerlessVPCAccess\ListLocationsResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_ServerlessVPCAccess_Resource_ProjectsLocations');
