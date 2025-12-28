<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\StoragePoolType;
use Google\Service\Compute\StoragePoolTypeAggregatedList;
use Google\Service\Compute\StoragePoolTypeList;


class StoragePoolTypes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], StoragePoolTypeAggregatedList::class);
  }
  
  public function get($project, $zone, $storagePoolType, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'storagePoolType' => $storagePoolType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StoragePoolType::class);
  }
  
  public function listStoragePoolTypes($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], StoragePoolTypeList::class);
  }
}


class_alias(StoragePoolTypes::class, 'Google_Service_Compute_Resource_StoragePoolTypes');
