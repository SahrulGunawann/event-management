<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ProductPurchase;
use Google\Service\AndroidPublisher\ProductPurchasesAcknowledgeRequest;


class PurchasesProducts extends \Google\Service\Resource
{
  
  public function acknowledge($packageName, $productId, $token, ProductPurchasesAcknowledgeRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'token' => $token, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('acknowledge', [$params]);
  }
  
  public function consume($packageName, $productId, $token, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'token' => $token];
    $params = array_merge($params, $optParams);
    return $this->call('consume', [$params]);
  }
  
  public function get($packageName, $productId, $token, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'token' => $token];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ProductPurchase::class);
  }
}


class_alias(PurchasesProducts::class, 'Google_Service_AndroidPublisher_Resource_PurchasesProducts');
