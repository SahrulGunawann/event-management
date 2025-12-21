<?php


namespace Google\Service\DeploymentManager\Resource;

use Google\Service\DeploymentManager\Operation;
use Google\Service\DeploymentManager\OperationsListResponse;


class Operations extends \Google\Service\Resource
{
  
  public function get($project, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listOperations($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperationsListResponse::class);
  }
}


class_alias(Operations::class, 'Google_Service_DeploymentManager_Resource_Operations');
