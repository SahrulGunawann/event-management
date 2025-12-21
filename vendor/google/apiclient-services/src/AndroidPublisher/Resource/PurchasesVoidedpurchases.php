<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\VoidedPurchasesListResponse;


class PurchasesVoidedpurchases extends \Google\Service\Resource
{
  
  public function listPurchasesVoidedpurchases($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VoidedPurchasesListResponse::class);
  }
}


class_alias(PurchasesVoidedpurchases::class, 'Google_Service_AndroidPublisher_Resource_PurchasesVoidedpurchases');
