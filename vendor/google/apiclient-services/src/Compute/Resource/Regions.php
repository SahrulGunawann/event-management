<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Region;
use Google\Service\Compute\RegionList;


class Regions extends \Google\Service\Resource
{
  
  public function get($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Region::class);
  }
  
  public function listRegions($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RegionList::class);
  }
}


class_alias(Regions::class, 'Google_Service_Compute_Resource_Regions');
