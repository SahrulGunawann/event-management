<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Playlist;
use Google\Service\YouTube\PlaylistListResponse;


class Playlists extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, Playlist $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Playlist::class);
  }
  
  public function listPlaylists($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistListResponse::class);
  }
  
  public function update($part, Playlist $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Playlist::class);
  }
}


class_alias(Playlists::class, 'Google_Service_YouTube_Resource_Playlists');
