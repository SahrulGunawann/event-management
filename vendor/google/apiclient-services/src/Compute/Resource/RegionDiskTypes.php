<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\DiskType;
use Google\Service\Compute\RegionDiskTypeList;


class RegionDiskTypes extends \Google\Service\Resource
{
  
  public function get($project, $region, $diskType, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'diskType' => $diskType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DiskType::class);
  }
  
  public function listRegionDiskTypes($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RegionDiskTypeList::class);
  }
}


class_alias(RegionDiskTypes::class, 'Google_Service_Compute_Resource_RegionDiskTypes');
