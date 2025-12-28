<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Collection;
use Google\Service\ShoppingContent\ListCollectionsResponse;


class Collections extends \Google\Service\Resource
{
  
  public function create($merchantId, Collection $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Collection::class);
  }
  
  public function delete($merchantId, $collectionId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'collectionId' => $collectionId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $collectionId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'collectionId' => $collectionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Collection::class);
  }
  
  public function listCollections($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCollectionsResponse::class);
  }
}


class_alias(Collections::class, 'Google_Service_ShoppingContent_Resource_Collections');
