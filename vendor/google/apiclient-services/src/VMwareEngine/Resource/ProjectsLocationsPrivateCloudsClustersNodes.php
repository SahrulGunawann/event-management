<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListNodesResponse;
use Google\Service\VMwareEngine\Node;


class ProjectsLocationsPrivateCloudsClustersNodes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Node::class);
  }
  
  public function listProjectsLocationsPrivateCloudsClustersNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNodesResponse::class);
  }
}


class_alias(ProjectsLocationsPrivateCloudsClustersNodes::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateCloudsClustersNodes');
