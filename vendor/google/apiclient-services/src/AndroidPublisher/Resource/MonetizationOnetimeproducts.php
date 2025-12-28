<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\BatchDeleteOneTimeProductsRequest;
use Google\Service\AndroidPublisher\BatchGetOneTimeProductsResponse;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductsRequest;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductsResponse;
use Google\Service\AndroidPublisher\ListOneTimeProductsResponse;
use Google\Service\AndroidPublisher\OneTimeProduct;


class MonetizationOnetimeproducts extends \Google\Service\Resource
{
  
  public function batchDelete($packageName, BatchDeleteOneTimeProductsRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params]);
  }
  
  public function batchGet($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetOneTimeProductsResponse::class);
  }
  
  public function batchUpdate($packageName, BatchUpdateOneTimeProductsRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateOneTimeProductsResponse::class);
  }
  
  public function delete($packageName, $productId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($packageName, $productId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OneTimeProduct::class);
  }
  
  public function listMonetizationOnetimeproducts($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOneTimeProductsResponse::class);
  }
  
  public function patch($packageName, $productId, OneTimeProduct $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], OneTimeProduct::class);
  }
}


class_alias(MonetizationOnetimeproducts::class, 'Google_Service_AndroidPublisher_Resource_MonetizationOnetimeproducts');
