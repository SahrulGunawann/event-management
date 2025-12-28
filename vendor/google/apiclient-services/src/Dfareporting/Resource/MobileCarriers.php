<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\MobileCarrier;
use Google\Service\Dfareporting\MobileCarriersListResponse;


class MobileCarriers extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MobileCarrier::class);
  }
  
  public function listMobileCarriers($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MobileCarriersListResponse::class);
  }
}


class_alias(MobileCarriers::class, 'Google_Service_Dfareporting_Resource_MobileCarriers');
