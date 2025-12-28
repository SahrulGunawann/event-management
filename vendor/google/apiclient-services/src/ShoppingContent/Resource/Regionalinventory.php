<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\RegionalInventory as RegionalInventoryModel;
use Google\Service\ShoppingContent\RegionalinventoryCustomBatchRequest;
use Google\Service\ShoppingContent\RegionalinventoryCustomBatchResponse;


class Regionalinventory extends \Google\Service\Resource
{
  
  public function custombatch(RegionalinventoryCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], RegionalinventoryCustomBatchResponse::class);
  }
  
  public function insert($merchantId, $productId, RegionalInventoryModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], RegionalInventoryModel::class);
  }
}


class_alias(Regionalinventory::class, 'Google_Service_ShoppingContent_Resource_Regionalinventory');
