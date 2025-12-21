<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\GetOffersResponse;
use Google\Service\AdExchangeBuyer\Product;


class Products extends \Google\Service\Resource
{
  
  public function get($productId, $optParams = [])
  {
    $params = ['productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Product::class);
  }
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GetOffersResponse::class);
  }
}


class_alias(Products::class, 'Google_Service_AdExchangeBuyer_Resource_Products');
