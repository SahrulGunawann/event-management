<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ProductPurchaseV2;


class PurchasesProductsv2 extends \Google\Service\Resource
{
  
  public function getproductpurchasev2($packageName, $token, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'token' => $token];
    $params = array_merge($params, $optParams);
    return $this->call('getproductpurchasev2', [$params], ProductPurchaseV2::class);
  }
}


class_alias(PurchasesProductsv2::class, 'Google_Service_AndroidPublisher_Resource_PurchasesProductsv2');
