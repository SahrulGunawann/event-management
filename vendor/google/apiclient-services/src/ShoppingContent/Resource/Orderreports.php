<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\OrderreportsListDisbursementsResponse;
use Google\Service\ShoppingContent\OrderreportsListTransactionsResponse;


class Orderreports extends \Google\Service\Resource
{
  
  public function listdisbursements($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('listdisbursements', [$params], OrderreportsListDisbursementsResponse::class);
  }
  
  public function listtransactions($merchantId, $disbursementId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'disbursementId' => $disbursementId];
    $params = array_merge($params, $optParams);
    return $this->call('listtransactions', [$params], OrderreportsListTransactionsResponse::class);
  }
}


class_alias(Orderreports::class, 'Google_Service_ShoppingContent_Resource_Orderreports');
