<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\ZoneList;


class RegionZones extends \Google\Service\Resource
{
  
  public function listRegionZones($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ZoneList::class);
  }
}


class_alias(RegionZones::class, 'Google_Service_Compute_Resource_RegionZones');
