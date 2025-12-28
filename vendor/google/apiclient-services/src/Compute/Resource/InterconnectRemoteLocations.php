<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InterconnectRemoteLocation;
use Google\Service\Compute\InterconnectRemoteLocationList;


class InterconnectRemoteLocations extends \Google\Service\Resource
{
  
  public function get($project, $interconnectRemoteLocation, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectRemoteLocation' => $interconnectRemoteLocation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InterconnectRemoteLocation::class);
  }
  
  public function listInterconnectRemoteLocations($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectRemoteLocationList::class);
  }
}


class_alias(InterconnectRemoteLocations::class, 'Google_Service_Compute_Resource_InterconnectRemoteLocations');
