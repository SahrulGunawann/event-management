<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\OperatingSystemVersion;
use Google\Service\Dfareporting\OperatingSystemVersionsListResponse;


class OperatingSystemVersions extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OperatingSystemVersion::class);
  }
  
  public function listOperatingSystemVersions($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperatingSystemVersionsListResponse::class);
  }
}


class_alias(OperatingSystemVersions::class, 'Google_Service_Dfareporting_Resource_OperatingSystemVersions');
