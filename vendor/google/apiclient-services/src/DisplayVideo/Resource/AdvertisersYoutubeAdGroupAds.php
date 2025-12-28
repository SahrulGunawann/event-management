<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\ListYoutubeAdGroupAdsResponse;
use Google\Service\DisplayVideo\YoutubeAdGroupAd;


class AdvertisersYoutubeAdGroupAds extends \Google\Service\Resource
{
  
  public function get($advertiserId, $youtubeAdGroupAdId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'youtubeAdGroupAdId' => $youtubeAdGroupAdId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], YoutubeAdGroupAd::class);
  }
  
  public function listAdvertisersYoutubeAdGroupAds($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListYoutubeAdGroupAdsResponse::class);
  }
}


class_alias(AdvertisersYoutubeAdGroupAds::class, 'Google_Service_DisplayVideo_Resource_AdvertisersYoutubeAdGroupAds');
