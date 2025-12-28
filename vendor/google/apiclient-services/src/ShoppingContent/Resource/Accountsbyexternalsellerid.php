<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Account;


class Accountsbyexternalsellerid extends \Google\Service\Resource
{
  
  public function get($merchantId, $externalSellerId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'externalSellerId' => $externalSellerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
}


class_alias(Accountsbyexternalsellerid::class, 'Google_Service_ShoppingContent_Resource_Accountsbyexternalsellerid');
