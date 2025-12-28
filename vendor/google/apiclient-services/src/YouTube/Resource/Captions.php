<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Caption;
use Google\Service\YouTube\CaptionListResponse;


class Captions extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function download($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params]);
  }
  
  public function insert($part, Caption $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Caption::class);
  }
  
  public function listCaptions($part, $videoId, $optParams = [])
  {
    $params = ['part' => $part, 'videoId' => $videoId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CaptionListResponse::class);
  }
  
  public function update($part, Caption $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Caption::class);
  }
}


class_alias(Captions::class, 'Google_Service_YouTube_Resource_Captions');
