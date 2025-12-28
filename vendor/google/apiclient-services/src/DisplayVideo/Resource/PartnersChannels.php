<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\Channel;
use Google\Service\DisplayVideo\ListChannelsResponse;


class PartnersChannels extends \Google\Service\Resource
{
  
  public function create($partnerId, Channel $postBody, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Channel::class);
  }
  
  public function get($partnerId, $channelId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'channelId' => $channelId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Channel::class);
  }
  
  public function listPartnersChannels($partnerId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListChannelsResponse::class);
  }
  
  public function patch($partnerId, $channelId, Channel $postBody, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'channelId' => $channelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Channel::class);
  }
}


class_alias(PartnersChannels::class, 'Google_Service_DisplayVideo_Resource_PartnersChannels');
