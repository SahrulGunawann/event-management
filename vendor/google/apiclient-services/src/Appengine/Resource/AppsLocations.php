<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\ListLocationsResponse;
use Google\Service\Appengine\Location;


class AppsLocations extends \Google\Service\Resource
{
  
  public function get($appsId, $locationsId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'locationsId' => $locationsId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listAppsLocations($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(AppsLocations::class, 'Google_Service_Appengine_Resource_AppsLocations');
