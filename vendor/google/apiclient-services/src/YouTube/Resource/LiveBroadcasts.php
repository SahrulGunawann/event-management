<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Cuepoint;
use Google\Service\YouTube\LiveBroadcast;
use Google\Service\YouTube\LiveBroadcastListResponse;


class LiveBroadcasts extends \Google\Service\Resource
{
  
  public function bind($id, $part, $optParams = [])
  {
    $params = ['id' => $id, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('bind', [$params], LiveBroadcast::class);
  }
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, LiveBroadcast $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveBroadcast::class);
  }
  
  public function insertCuepoint(Cuepoint $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insertCuepoint', [$params], Cuepoint::class);
  }
  
  public function listLiveBroadcasts($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveBroadcastListResponse::class);
  }
  
  public function transition($broadcastStatus, $id, $part, $optParams = [])
  {
    $params = ['broadcastStatus' => $broadcastStatus, 'id' => $id, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('transition', [$params], LiveBroadcast::class);
  }
  
  public function update($part, LiveBroadcast $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LiveBroadcast::class);
  }
}


class_alias(LiveBroadcasts::class, 'Google_Service_YouTube_Resource_LiveBroadcasts');
