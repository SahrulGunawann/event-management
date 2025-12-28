<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\InAppProduct;
use Google\Service\AndroidPublisher\InappproductsBatchDeleteRequest;
use Google\Service\AndroidPublisher\InappproductsBatchGetResponse;
use Google\Service\AndroidPublisher\InappproductsBatchUpdateRequest;
use Google\Service\AndroidPublisher\InappproductsBatchUpdateResponse;
use Google\Service\AndroidPublisher\InappproductsListResponse;


class Inappproducts extends \Google\Service\Resource
{
  
  public function batchDelete($packageName, InappproductsBatchDeleteRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params]);
  }
  
  public function batchGet($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], InappproductsBatchGetResponse::class);
  }
  
  public function batchUpdate($packageName, InappproductsBatchUpdateRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], InappproductsBatchUpdateResponse::class);
  }
  
  public function delete($packageName, $sku, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'sku' => $sku];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($packageName, $sku, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'sku' => $sku];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InAppProduct::class);
  }
  
  public function insert($packageName, InAppProduct $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], InAppProduct::class);
  }
  
  public function listInappproducts($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InappproductsListResponse::class);
  }
  
  public function patch($packageName, $sku, InAppProduct $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'sku' => $sku, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], InAppProduct::class);
  }
  
  public function update($packageName, $sku, InAppProduct $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'sku' => $sku, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], InAppProduct::class);
  }
}


class_alias(Inappproducts::class, 'Google_Service_AndroidPublisher_Resource_Inappproducts');
