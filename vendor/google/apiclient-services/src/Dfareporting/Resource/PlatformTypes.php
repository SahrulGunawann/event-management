<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\PlatformType;
use Google\Service\Dfareporting\PlatformTypesListResponse;


class PlatformTypes extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PlatformType::class);
  }
  
  public function listPlatformTypes($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlatformTypesListResponse::class);
  }
}


class_alias(PlatformTypes::class, 'Google_Service_Dfareporting_Resource_PlatformTypes');
