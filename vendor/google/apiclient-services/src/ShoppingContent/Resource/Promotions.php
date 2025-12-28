<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListPromotionResponse;
use Google\Service\ShoppingContent\Promotion;


class Promotions extends \Google\Service\Resource
{
  
  public function create($merchantId, Promotion $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Promotion::class);
  }
  
  public function get($merchantId, $id, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Promotion::class);
  }
  
  public function listPromotions($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPromotionResponse::class);
  }
}


class_alias(Promotions::class, 'Google_Service_ShoppingContent_Resource_Promotions');
