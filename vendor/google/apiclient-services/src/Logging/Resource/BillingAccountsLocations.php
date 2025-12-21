<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLocationsResponse;
use Google\Service\Logging\Location;


class BillingAccountsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listBillingAccountsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(BillingAccountsLocations::class, 'Google_Service_Logging_Resource_BillingAccountsLocations');
