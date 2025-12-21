<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\CustomChannel;
use Google\Service\AdSenseHost\CustomChannels as CustomChannelsModel;


class Customchannels extends \Google\Service\Resource
{
  
  public function delete($adClientId, $customChannelId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'customChannelId' => $customChannelId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], CustomChannel::class);
  }
  
  public function get($adClientId, $customChannelId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'customChannelId' => $customChannelId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomChannel::class);
  }
  
  public function insert($adClientId, CustomChannel $postBody, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CustomChannel::class);
  }
  
  public function listCustomchannels($adClientId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CustomChannelsModel::class);
  }
  
  public function patch($adClientId, $customChannelId, CustomChannel $postBody, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'customChannelId' => $customChannelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomChannel::class);
  }
  
  public function update($adClientId, CustomChannel $postBody, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CustomChannel::class);
  }
}


class_alias(Customchannels::class, 'Google_Service_AdSenseHost_Resource_Customchannels');
