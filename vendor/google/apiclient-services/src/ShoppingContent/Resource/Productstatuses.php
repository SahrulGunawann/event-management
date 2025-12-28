<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ProductStatus;
use Google\Service\ShoppingContent\ProductstatusesCustomBatchRequest;
use Google\Service\ShoppingContent\ProductstatusesCustomBatchResponse;
use Google\Service\ShoppingContent\ProductstatusesListResponse;


class Productstatuses extends \Google\Service\Resource
{
  
  public function custombatch(ProductstatusesCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], ProductstatusesCustomBatchResponse::class);
  }
  
  public function get($merchantId, $productId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ProductStatus::class);
  }
  
  public function listProductstatuses($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ProductstatusesListResponse::class);
  }
}


class_alias(Productstatuses::class, 'Google_Service_ShoppingContent_Resource_Productstatuses');
