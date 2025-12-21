<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\OperationList;


class ZoneOperations extends \Google\Service\Resource
{
  
  public function delete($project, $zone, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($project, $zone, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listZoneOperations($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperationList::class);
  }
  
  public function wait($project, $zone, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('wait', [$params], Operation::class);
  }
}


class_alias(ZoneOperations::class, 'Google_Service_Compute_Resource_ZoneOperations');
