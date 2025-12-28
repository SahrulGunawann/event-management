<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\OperationList;


class RegionOperations extends \Google\Service\Resource
{
  
  public function delete($project, $region, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($project, $region, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listRegionOperations($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperationList::class);
  }
  
  public function wait($project, $region, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('wait', [$params], Operation::class);
  }
}


class_alias(RegionOperations::class, 'Google_Service_Compute_Resource_RegionOperations');
