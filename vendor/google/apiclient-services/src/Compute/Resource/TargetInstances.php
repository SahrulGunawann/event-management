<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SecurityPolicyReference;
use Google\Service\Compute\TargetInstance;
use Google\Service\Compute\TargetInstanceAggregatedList;
use Google\Service\Compute\TargetInstanceList;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class TargetInstances extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetInstanceAggregatedList::class);
  }
  
  public function delete($project, $zone, $targetInstance, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'targetInstance' => $targetInstance];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $targetInstance, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'targetInstance' => $targetInstance];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetInstance::class);
  }
  
  public function insert($project, $zone, TargetInstance $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetInstances($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetInstanceList::class);
  }
  
  public function setSecurityPolicy($project, $zone, $targetInstance, SecurityPolicyReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'targetInstance' => $targetInstance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSecurityPolicy', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $zone, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(TargetInstances::class, 'Google_Service_Compute_Resource_TargetInstances');
