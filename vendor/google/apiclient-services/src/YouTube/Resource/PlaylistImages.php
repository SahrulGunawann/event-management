<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\PlaylistImage;
use Google\Service\YouTube\PlaylistImageListResponse;


class PlaylistImages extends \Google\Service\Resource
{
  
  public function delete($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert(PlaylistImage $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlaylistImage::class);
  }
  
  public function listPlaylistImages($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistImageListResponse::class);
  }
  
  public function update(PlaylistImage $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlaylistImage::class);
  }
}


class_alias(PlaylistImages::class, 'Google_Service_YouTube_Resource_PlaylistImages');
