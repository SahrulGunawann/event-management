<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Track;
use Google\Service\AndroidPublisher\TrackConfig;
use Google\Service\AndroidPublisher\TracksListResponse;


class EditsTracks extends \Google\Service\Resource
{
  
  public function create($packageName, $editId, TrackConfig $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Track::class);
  }
  
  public function get($packageName, $editId, $track, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Track::class);
  }
  
  public function listEditsTracks($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TracksListResponse::class);
  }
  
  public function patch($packageName, $editId, $track, Track $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Track::class);
  }
  
  public function update($packageName, $editId, $track, Track $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Track::class);
  }
}


class_alias(EditsTracks::class, 'Google_Service_AndroidPublisher_Resource_EditsTracks');
