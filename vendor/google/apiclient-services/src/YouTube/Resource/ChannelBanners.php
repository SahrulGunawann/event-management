<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ChannelBannerResource;


class ChannelBanners extends \Google\Service\Resource
{
  
  public function insert(ChannelBannerResource $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ChannelBannerResource::class);
  }
}


class_alias(ChannelBanners::class, 'Google_Service_YouTube_Resource_ChannelBanners');
