<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\SettlementReport;
use Google\Service\ShoppingContent\SettlementreportsListResponse;


class Settlementreports extends \Google\Service\Resource
{
  
  public function get($merchantId, $settlementId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'settlementId' => $settlementId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SettlementReport::class);
  }
  
  public function listSettlementreports($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SettlementreportsListResponse::class);
  }
}


class_alias(Settlementreports::class, 'Google_Service_ShoppingContent_Resource_Settlementreports');
