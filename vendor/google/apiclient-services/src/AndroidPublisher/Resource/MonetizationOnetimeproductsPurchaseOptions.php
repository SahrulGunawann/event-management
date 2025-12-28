<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\BatchDeletePurchaseOptionsRequest;
use Google\Service\AndroidPublisher\BatchUpdatePurchaseOptionStatesRequest;
use Google\Service\AndroidPublisher\BatchUpdatePurchaseOptionStatesResponse;


class MonetizationOnetimeproductsPurchaseOptions extends \Google\Service\Resource
{
  
  public function batchDelete($packageName, $productId, BatchDeletePurchaseOptionsRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params]);
  }
  
  public function batchUpdateStates($packageName, $productId, BatchUpdatePurchaseOptionStatesRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdateStates', [$params], BatchUpdatePurchaseOptionStatesResponse::class);
  }
}


class_alias(MonetizationOnetimeproductsPurchaseOptions::class, 'Google_Service_AndroidPublisher_Resource_MonetizationOnetimeproductsPurchaseOptions');
