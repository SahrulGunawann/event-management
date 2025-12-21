<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListRepricingProductReportsResponse;


class ProductstatusesRepricingreports extends \Google\Service\Resource
{
  
  public function listProductstatusesRepricingreports($merchantId, $productId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRepricingProductReportsResponse::class);
  }
}


class_alias(ProductstatusesRepricingreports::class, 'Google_Service_ShoppingContent_Resource_ProductstatusesRepricingreports');
