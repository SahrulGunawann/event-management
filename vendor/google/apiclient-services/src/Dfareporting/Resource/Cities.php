<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CitiesListResponse;


class Cities extends \Google\Service\Resource
{
  
  public function listCities($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CitiesListResponse::class);
  }
}


class_alias(Cities::class, 'Google_Service_Dfareporting_Resource_Cities');
