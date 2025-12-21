<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Cuepoint;


class YoutubeV3LiveBroadcastsCuepoint extends \Google\Service\Resource
{
  
  public function create($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Cuepoint::class);
  }
}


class_alias(YoutubeV3LiveBroadcastsCuepoint::class, 'Google_Service_YouTube_Resource_YoutubeV3LiveBroadcastsCuepoint');
