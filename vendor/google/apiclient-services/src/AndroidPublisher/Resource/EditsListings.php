<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Listing;
use Google\Service\AndroidPublisher\ListingsListResponse;


class EditsListings extends \Google\Service\Resource
{
  
  public function delete($packageName, $editId, $language, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function deleteall($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('deleteall', [$params]);
  }
  
  public function get($packageName, $editId, $language, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Listing::class);
  }
  
  public function listEditsListings($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListingsListResponse::class);
  }
  
  public function patch($packageName, $editId, $language, Listing $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Listing::class);
  }
  
  public function update($packageName, $editId, $language, Listing $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Listing::class);
  }
}


class_alias(EditsListings::class, 'Google_Service_AndroidPublisher_Resource_EditsListings');
