<?php


namespace Google\Service\DeploymentManager\Resource;

use Google\Service\DeploymentManager\TypesListResponse;


class Types extends \Google\Service\Resource
{
  
  public function listTypes($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TypesListResponse::class);
  }
}


class_alias(Types::class, 'Google_Service_DeploymentManager_Resource_Types');
