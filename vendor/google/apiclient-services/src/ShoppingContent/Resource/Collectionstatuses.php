<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\CollectionStatus;
use Google\Service\ShoppingContent\ListCollectionStatusesResponse;


class Collectionstatuses extends \Google\Service\Resource
{
  
  public function get($merchantId, $collectionId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'collectionId' => $collectionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CollectionStatus::class);
  }
  
  public function listCollectionstatuses($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCollectionStatusesResponse::class);
  }
}


class_alias(Collectionstatuses::class, 'Google_Service_ShoppingContent_Resource_Collectionstatuses');
