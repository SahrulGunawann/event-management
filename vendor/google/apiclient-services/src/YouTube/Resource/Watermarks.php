<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\InvideoBranding;


class Watermarks extends \Google\Service\Resource
{
  
  public function set($channelId, InvideoBranding $postBody, $optParams = [])
  {
    $params = ['channelId' => $channelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params]);
  }
  
  public function unsetWatermarks($channelId, $optParams = [])
  {
    $params = ['channelId' => $channelId];
    $params = array_merge($params, $optParams);
    return $this->call('unset', [$params]);
  }
}


class_alias(Watermarks::class, 'Google_Service_YouTube_Resource_Watermarks');
