<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Testers;


class EditsTesters extends \Google\Service\Resource
{
  
  public function get($packageName, $editId, $track, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Testers::class);
  }
  
  public function patch($packageName, $editId, $track, Testers $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Testers::class);
  }
  
  public function update($packageName, $editId, $track, Testers $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Testers::class);
  }
}


class_alias(EditsTesters::class, 'Google_Service_AndroidPublisher_Resource_EditsTesters');
