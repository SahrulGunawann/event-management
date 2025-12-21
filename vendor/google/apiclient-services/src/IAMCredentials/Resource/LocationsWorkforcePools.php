<?php


namespace Google\Service\IAMCredentials\Resource;

use Google\Service\IAMCredentials\WorkforcePoolAllowedLocations;


class LocationsWorkforcePools extends \Google\Service\Resource
{
  
  public function getAllowedLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAllowedLocations', [$params], WorkforcePoolAllowedLocations::class);
  }
}


class_alias(LocationsWorkforcePools::class, 'Google_Service_IAMCredentials_Resource_LocationsWorkforcePools');
