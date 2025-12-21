<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Advertiser;
use Google\Service\Dfareporting\AdvertisersListResponse;


class Advertisers extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Advertiser::class);
  }
  
  public function insert($profileId, Advertiser $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Advertiser::class);
  }
  
  public function listAdvertisers($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdvertisersListResponse::class);
  }
  
  public function patch($profileId, $id, Advertiser $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Advertiser::class);
  }
  
  public function update($profileId, Advertiser $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Advertiser::class);
  }
}


class_alias(Advertisers::class, 'Google_Service_Dfareporting_Resource_Advertisers');
