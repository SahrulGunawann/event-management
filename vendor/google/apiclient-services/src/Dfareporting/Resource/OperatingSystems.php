<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\OperatingSystem;
use Google\Service\Dfareporting\OperatingSystemsListResponse;


class OperatingSystems extends \Google\Service\Resource
{
  
  public function get($profileId, $dartId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'dartId' => $dartId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OperatingSystem::class);
  }
  
  public function listOperatingSystems($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperatingSystemsListResponse::class);
  }
}


class_alias(OperatingSystems::class, 'Google_Service_Dfareporting_Resource_OperatingSystems');
