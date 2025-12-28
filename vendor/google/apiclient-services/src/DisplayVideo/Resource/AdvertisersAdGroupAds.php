<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\AdGroupAd;
use Google\Service\DisplayVideo\ListAdGroupAdsResponse;


class AdvertisersAdGroupAds extends \Google\Service\Resource
{
  
  public function get($advertiserId, $adGroupAdId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'adGroupAdId' => $adGroupAdId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdGroupAd::class);
  }
  
  public function listAdvertisersAdGroupAds($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAdGroupAdsResponse::class);
  }
}


class_alias(AdvertisersAdGroupAds::class, 'Google_Service_DisplayVideo_Resource_AdvertisersAdGroupAds');
