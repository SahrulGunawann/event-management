<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\LiveChatMessageListResponse;


class YoutubeV3LiveChatMessages extends \Google\Service\Resource
{
  
  public function stream($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('stream', [$params], LiveChatMessageListResponse::class);
  }
}


class_alias(YoutubeV3LiveChatMessages::class, 'Google_Service_YouTube_Resource_YoutubeV3LiveChatMessages');
