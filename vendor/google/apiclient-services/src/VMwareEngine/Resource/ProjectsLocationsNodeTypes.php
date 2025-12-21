<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListNodeTypesResponse;
use Google\Service\VMwareEngine\NodeType;


class ProjectsLocationsNodeTypes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NodeType::class);
  }
  
  public function listProjectsLocationsNodeTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNodeTypesResponse::class);
  }
}


class_alias(ProjectsLocationsNodeTypes::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsNodeTypes');
