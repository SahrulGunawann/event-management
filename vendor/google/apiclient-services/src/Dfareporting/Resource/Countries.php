<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CountriesListResponse;
use Google\Service\Dfareporting\Country;


class Countries extends \Google\Service\Resource
{
  
  public function get($profileId, $dartId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'dartId' => $dartId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Country::class);
  }
  
  public function listCountries($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CountriesListResponse::class);
  }
}


class_alias(Countries::class, 'Google_Service_Dfareporting_Resource_Countries');
