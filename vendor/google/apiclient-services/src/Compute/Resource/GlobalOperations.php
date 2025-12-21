<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\OperationAggregatedList;
use Google\Service\Compute\OperationList;


class GlobalOperations extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], OperationAggregatedList::class);
  }
  
  public function delete($project, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($project, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listGlobalOperations($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperationList::class);
  }
  
  public function wait($project, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('wait', [$params], Operation::class);
  }
}


class_alias(GlobalOperations::class, 'Google_Service_Compute_Resource_GlobalOperations');
