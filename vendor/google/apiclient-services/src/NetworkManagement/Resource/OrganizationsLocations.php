<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListLocationsResponse;
use Google\Service\NetworkManagement\Location;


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


class_alias(OrganizationsLocations::class, 'Google_Service_NetworkManagement_Resource_OrganizationsLocations');
