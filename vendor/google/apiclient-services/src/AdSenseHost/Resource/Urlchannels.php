<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\UrlChannel;
use Google\Service\AdSenseHost\UrlChannels as UrlChannelsModel;


class Urlchannels extends \Google\Service\Resource
{
  
  public function delete($adClientId, $urlChannelId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'urlChannelId' => $urlChannelId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], UrlChannel::class);
  }
  
  public function insert($adClientId, UrlChannel $postBody, $optParams = [])
  {
    $params = ['adClientId' => $adClientId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], UrlChannel::class);
  }
  
  public function listUrlchannels($adClientId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UrlChannelsModel::class);
  }
}


class_alias(Urlchannels::class, 'Google_Service_AdSenseHost_Resource_Urlchannels');
