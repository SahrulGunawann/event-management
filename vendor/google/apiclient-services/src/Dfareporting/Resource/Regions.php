<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\RegionsListResponse;


class Regions extends \Google\Service\Resource
{
  
  public function listRegions($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RegionsListResponse::class);
  }
}


class_alias(Regions::class, 'Google_Service_Dfareporting_Resource_Regions');
