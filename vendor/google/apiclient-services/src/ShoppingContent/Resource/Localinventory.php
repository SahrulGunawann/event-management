<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\LocalInventory as LocalInventoryModel;
use Google\Service\ShoppingContent\LocalinventoryCustomBatchRequest;
use Google\Service\ShoppingContent\LocalinventoryCustomBatchResponse;


class Localinventory extends \Google\Service\Resource
{
  
  public function custombatch(LocalinventoryCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], LocalinventoryCustomBatchResponse::class);
  }
  
  public function insert($merchantId, $productId, LocalInventoryModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LocalInventoryModel::class);
  }
}


class_alias(Localinventory::class, 'Google_Service_ShoppingContent_Resource_Localinventory');
