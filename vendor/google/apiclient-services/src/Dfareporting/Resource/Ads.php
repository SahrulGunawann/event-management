<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Ad;
use Google\Service\Dfareporting\AdsListResponse;


class Ads extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Ad::class);
  }
  
  public function insert($profileId, Ad $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Ad::class);
  }
  
  public function listAds($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdsListResponse::class);
  }
  
  public function patch($profileId, $id, Ad $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Ad::class);
  }
  
  public function update($profileId, Ad $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Ad::class);
  }
}


class_alias(Ads::class, 'Google_Service_Dfareporting_Resource_Ads');
