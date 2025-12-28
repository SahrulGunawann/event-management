<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\BatchGetStatsResponse;


class YoutubeV3Videos extends \Google\Service\Resource
{
  
  public function batchGetStats($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('batchGetStats', [$params], BatchGetStatsResponse::class);
  }
}


class_alias(YoutubeV3Videos::class, 'Google_Service_YouTube_Resource_YoutubeV3Videos');
