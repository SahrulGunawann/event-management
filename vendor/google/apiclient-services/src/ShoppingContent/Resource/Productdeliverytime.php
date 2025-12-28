<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ProductDeliveryTime as ProductDeliveryTimeModel;


class Productdeliverytime extends \Google\Service\Resource
{
  
  public function create($merchantId, ProductDeliveryTimeModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ProductDeliveryTimeModel::class);
  }
  
  public function delete($merchantId, $productId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $productId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ProductDeliveryTimeModel::class);
  }
}


class_alias(Productdeliverytime::class, 'Google_Service_ShoppingContent_Resource_Productdeliverytime');
