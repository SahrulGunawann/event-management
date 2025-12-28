<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\SettlementtransactionsListResponse;


class Settlementtransactions extends \Google\Service\Resource
{
  
  public function listSettlementtransactions($merchantId, $settlementId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'settlementId' => $settlementId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SettlementtransactionsListResponse::class);
  }
}


class_alias(Settlementtransactions::class, 'Google_Service_ShoppingContent_Resource_Settlementtransactions');
