<?php


namespace Google\Service\MyBusinessBusinessCalls\Resource;

use Google\Service\MyBusinessBusinessCalls\ListBusinessCallsInsightsResponse;


class LocationsBusinesscallsinsights extends \Google\Service\Resource
{
  
  public function listLocationsBusinesscallsinsights($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBusinessCallsInsightsResponse::class);
  }
}


class_alias(LocationsBusinesscallsinsights::class, 'Google_Service_MyBusinessBusinessCalls_Resource_LocationsBusinesscallsinsights');
