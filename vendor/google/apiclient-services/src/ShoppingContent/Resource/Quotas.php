<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListMethodQuotasResponse;


class Quotas extends \Google\Service\Resource
{
  
  public function listQuotas($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMethodQuotasResponse::class);
  }
}


class_alias(Quotas::class, 'Google_Service_ShoppingContent_Resource_Quotas');
