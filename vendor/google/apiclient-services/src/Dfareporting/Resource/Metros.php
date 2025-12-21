<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\MetrosListResponse;


class Metros extends \Google\Service\Resource
{
  
  public function listMetros($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MetrosListResponse::class);
  }
}


class_alias(Metros::class, 'Google_Service_Dfareporting_Resource_Metros');
