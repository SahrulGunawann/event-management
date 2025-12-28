<?php


namespace Google\Service\MapsPlaces\Resource;

use Google\Service\MapsPlaces\GoogleMapsPlacesV1PhotoMedia;


class PlacesPhotos extends \Google\Service\Resource
{
  
  public function getMedia($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getMedia', [$params], GoogleMapsPlacesV1PhotoMedia::class);
  }
}


class_alias(PlacesPhotos::class, 'Google_Service_MapsPlaces_Resource_PlacesPhotos');
