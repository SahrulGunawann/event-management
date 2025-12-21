<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\PlaylistItem;
use Google\Service\YouTube\PlaylistItemListResponse;


class PlaylistItems extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, PlaylistItem $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlaylistItem::class);
  }
  
  public function listPlaylistItems($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistItemListResponse::class);
  }
  
  public function update($part, PlaylistItem $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlaylistItem::class);
  }
}


class_alias(PlaylistItems::class, 'Google_Service_YouTube_Resource_PlaylistItems');
