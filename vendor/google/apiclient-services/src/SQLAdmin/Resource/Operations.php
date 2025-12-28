<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\Operation;
use Google\Service\SQLAdmin\OperationsListResponse;
use Google\Service\SQLAdmin\SqladminEmpty;


class Operations extends \Google\Service\Resource
{
  
  public function cancel($project, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], SqladminEmpty::class);
  }
  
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


class_alias(Operations::class, 'Google_Service_SQLAdmin_Resource_Operations');
