<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Channel;
use Google\Service\YouTube\ChannelListResponse;


class Channels extends \Google\Service\Resource
{
  
  public function listChannels($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChannelListResponse::class);
  }
  
  public function update($part, Channel $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Channel::class);
  }
}


class_alias(Channels::class, 'Google_Service_YouTube_Resource_Channels');
