<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\StoragePool;
use Google\Service\Compute\StoragePoolAggregatedList;
use Google\Service\Compute\StoragePoolList;
use Google\Service\Compute\StoragePoolListDisks;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\ZoneSetPolicyRequest;


class StoragePools extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], StoragePoolAggregatedList::class);
  }
  
  public function delete($project, $zone, $storagePool, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'storagePool' => $storagePool];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $storagePool, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'storagePool' => $storagePool];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StoragePool::class);
  }
  
  public function getIamPolicy($project, $zone, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($project, $zone, StoragePool $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listStoragePools($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], StoragePoolList::class);
  }
  
  public function listDisks($project, $zone, $storagePool, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'storagePool' => $storagePool];
    $params = array_merge($params, $optParams);
    return $this->call('listDisks', [$params], StoragePoolListDisks::class);
  }
  
  public function setIamPolicy($project, $zone, $resource, ZoneSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($project, $zone, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
  
  public function update($project, $zone, $storagePool, StoragePool $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'storagePool' => $storagePool, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(StoragePools::class, 'Google_Service_Compute_Resource_StoragePools');
