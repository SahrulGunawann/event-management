<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\GetResourceResponse;
use Google\Service\Connectors\ListResourcesResponse;


class ProjectsLocationsConnectionsResources extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetResourceResponse::class);
  }
  
  public function listProjectsLocationsConnectionsResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResourcesResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsResources::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsResources');
