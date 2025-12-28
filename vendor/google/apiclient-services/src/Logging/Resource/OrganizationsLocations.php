<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLocationsResponse;
use Google\Service\Logging\Location;


class OrganizationsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listOrganizationsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(OrganizationsLocations::class, 'Google_Service_Logging_Resource_OrganizationsLocations');
