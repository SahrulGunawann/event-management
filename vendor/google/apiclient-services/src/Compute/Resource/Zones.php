<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Zone;
use Google\Service\Compute\ZoneList;


class Zones extends \Google\Service\Resource
{
  
  public function get($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Zone::class);
  }
  
  public function listZones($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ZoneList::class);
  }
}


class_alias(Zones::class, 'Google_Service_Compute_Resource_Zones');
