<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\LiveStream;
use Google\Service\YouTube\LiveStreamListResponse;


class LiveStreams extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, LiveStream $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveStream::class);
  }
  
  public function listLiveStreams($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveStreamListResponse::class);
  }
  
  public function update($part, LiveStream $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LiveStream::class);
  }
}


class_alias(LiveStreams::class, 'Google_Service_YouTube_Resource_LiveStreams');
