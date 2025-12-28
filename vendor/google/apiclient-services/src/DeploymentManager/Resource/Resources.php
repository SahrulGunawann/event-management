<?php


namespace Google\Service\DeploymentManager\Resource;

use Google\Service\DeploymentManager\DeploymentmanagerResource;
use Google\Service\DeploymentManager\ResourcesListResponse;


class Resources extends \Google\Service\Resource
{
  
  public function get($project, $deployment, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'deployment' => $deployment, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DeploymentmanagerResource::class);
  }
  
  public function listResources($project, $deployment, $optParams = [])
  {
    $params = ['project' => $project, 'deployment' => $deployment];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ResourcesListResponse::class);
  }
}


class_alias(Resources::class, 'Google_Service_DeploymentManager_Resource_Resources');
