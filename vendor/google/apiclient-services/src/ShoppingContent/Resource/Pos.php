<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\PosCustomBatchRequest;
use Google\Service\ShoppingContent\PosCustomBatchResponse;
use Google\Service\ShoppingContent\PosInventoryRequest;
use Google\Service\ShoppingContent\PosInventoryResponse;
use Google\Service\ShoppingContent\PosListResponse;
use Google\Service\ShoppingContent\PosSaleRequest;
use Google\Service\ShoppingContent\PosSaleResponse;
use Google\Service\ShoppingContent\PosStore;


class Pos extends \Google\Service\Resource
{
  
  public function custombatch(PosCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], PosCustomBatchResponse::class);
  }
  
  public function delete($merchantId, $targetMerchantId, $storeCode, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId, 'storeCode' => $storeCode];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $targetMerchantId, $storeCode, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId, 'storeCode' => $storeCode];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PosStore::class);
  }
  
  public function insert($merchantId, $targetMerchantId, PosStore $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PosStore::class);
  }
  
  public function inventory($merchantId, $targetMerchantId, PosInventoryRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('inventory', [$params], PosInventoryResponse::class);
  }
  
  public function listPos($merchantId, $targetMerchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PosListResponse::class);
  }
  
  public function sale($merchantId, $targetMerchantId, PosSaleRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'targetMerchantId' => $targetMerchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('sale', [$params], PosSaleResponse::class);
  }
}


class_alias(Pos::class, 'Google_Service_ShoppingContent_Resource_Pos');
