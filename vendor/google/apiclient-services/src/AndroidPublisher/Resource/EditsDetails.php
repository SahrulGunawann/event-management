<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\AppDetails;


class EditsDetails extends \Google\Service\Resource
{
  
  public function get($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AppDetails::class);
  }
  
  public function patch($packageName, $editId, AppDetails $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AppDetails::class);
  }
  
  public function update($packageName, $editId, AppDetails $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AppDetails::class);
  }
}


class_alias(EditsDetails::class, 'Google_Service_AndroidPublisher_Resource_EditsDetails');
