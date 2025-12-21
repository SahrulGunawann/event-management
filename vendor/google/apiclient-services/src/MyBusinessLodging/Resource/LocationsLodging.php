<?php


namespace Google\Service\MyBusinessLodging\Resource;

use Google\Service\MyBusinessLodging\GetGoogleUpdatedLodgingResponse;


class LocationsLodging extends \Google\Service\Resource
{
  
  public function getGoogleUpdated($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getGoogleUpdated', [$params], GetGoogleUpdatedLodgingResponse::class);
  }
}


class_alias(LocationsLodging::class, 'Google_Service_MyBusinessLodging_Resource_LocationsLodging');
