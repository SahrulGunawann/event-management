<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InterconnectLocation;
use Google\Service\Compute\InterconnectLocationList;


class InterconnectLocations extends \Google\Service\Resource
{
  
  public function get($project, $interconnectLocation, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectLocation' => $interconnectLocation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InterconnectLocation::class);
  }
  
  public function listInterconnectLocations($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectLocationList::class);
  }
}


class_alias(InterconnectLocations::class, 'Google_Service_Compute_Resource_InterconnectLocations');
