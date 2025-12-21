<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountStatus;


class Accountstatusesbyexternalsellerid extends \Google\Service\Resource
{
  
  public function get($merchantId, $externalSellerId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'externalSellerId' => $externalSellerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountStatus::class);
  }
}


class_alias(Accountstatusesbyexternalsellerid::class, 'Google_Service_ShoppingContent_Resource_Accountstatusesbyexternalsellerid');
