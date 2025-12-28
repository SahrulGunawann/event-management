<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InstanceReference;
use Google\Service\Compute\Operation;
use Google\Service\Compute\SecurityPolicyReference;
use Google\Service\Compute\TargetPool;
use Google\Service\Compute\TargetPoolAggregatedList;
use Google\Service\Compute\TargetPoolInstanceHealth;
use Google\Service\Compute\TargetPoolList;
use Google\Service\Compute\TargetPoolsAddHealthCheckRequest;
use Google\Service\Compute\TargetPoolsAddInstanceRequest;
use Google\Service\Compute\TargetPoolsRemoveHealthCheckRequest;
use Google\Service\Compute\TargetPoolsRemoveInstanceRequest;
use Google\Service\Compute\TargetReference;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class TargetPools extends \Google\Service\Resource
{
  
  public function addHealthCheck($project, $region, $targetPool, TargetPoolsAddHealthCheckRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addHealthCheck', [$params], Operation::class);
  }
  
  public function addInstance($project, $region, $targetPool, TargetPoolsAddInstanceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addInstance', [$params], Operation::class);
  }
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetPoolAggregatedList::class);
  }
  
  public function delete($project, $region, $targetPool, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $targetPool, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetPool::class);
  }
  
  public function getHealth($project, $region, $targetPool, InstanceReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getHealth', [$params], TargetPoolInstanceHealth::class);
  }
  
  public function insert($project, $region, TargetPool $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetPools($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetPoolList::class);
  }
  
  public function removeHealthCheck($project, $region, $targetPool, TargetPoolsRemoveHealthCheckRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeHealthCheck', [$params], Operation::class);
  }
  
  public function removeInstance($project, $region, $targetPool, TargetPoolsRemoveInstanceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeInstance', [$params], Operation::class);
  }
  
  public function setBackup($project, $region, $targetPool, TargetReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setBackup', [$params], Operation::class);
  }
  
  public function setSecurityPolicy($project, $region, $targetPool, SecurityPolicyReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetPool' => $targetPool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSecurityPolicy', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $region, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(TargetPools::class, 'Google_Service_Compute_Resource_TargetPools');
