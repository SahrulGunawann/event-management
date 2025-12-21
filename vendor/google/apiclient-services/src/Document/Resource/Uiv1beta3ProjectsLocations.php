<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudLocationListLocationsResponse;
use Google\Service\Document\GoogleCloudLocationLocation;


class Uiv1beta3ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudLocationLocation::class);
  }
  
  public function listUiv1beta3ProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudLocationListLocationsResponse::class);
  }
}


class_alias(Uiv1beta3ProjectsLocations::class, 'Google_Service_Document_Resource_Uiv1beta3ProjectsLocations');
