<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\DiskType;
use Google\Service\Compute\DiskTypeAggregatedList;
use Google\Service\Compute\DiskTypeList;


class DiskTypes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], DiskTypeAggregatedList::class);
  }
  
  public function get($project, $zone, $diskType, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'diskType' => $diskType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DiskType::class);
  }
  
  public function listDiskTypes($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DiskTypeList::class);
  }
}


class_alias(DiskTypes::class, 'Google_Service_Compute_Resource_DiskTypes');
