<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ConfigResource;
use Google\Service\Config\ListResourcesResponse;


class ProjectsLocationsDeploymentsRevisionsResources extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConfigResource::class);
  }
  
  public function listProjectsLocationsDeploymentsRevisionsResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResourcesResponse::class);
  }
}


class_alias(ProjectsLocationsDeploymentsRevisionsResources::class, 'Google_Service_Config_Resource_ProjectsLocationsDeploymentsRevisionsResources');
