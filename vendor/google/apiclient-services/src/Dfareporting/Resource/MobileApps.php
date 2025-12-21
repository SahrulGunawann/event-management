<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\MobileApp;
use Google\Service\Dfareporting\MobileAppsListResponse;


class MobileApps extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MobileApp::class);
  }
  
  public function listMobileApps($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MobileAppsListResponse::class);
  }
}


class_alias(MobileApps::class, 'Google_Service_Dfareporting_Resource_MobileApps');
