<?php


namespace Google\Service\SA360\Resource;

use Google\Service\SA360\GoogleAdsSearchads360V0ResourcesCustomColumn;
use Google\Service\SA360\GoogleAdsSearchads360V0ServicesListCustomColumnsResponse;


class CustomersCustomColumns extends \Google\Service\Resource
{
  
  public function get($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleAdsSearchads360V0ResourcesCustomColumn::class);
  }
  
  public function listCustomersCustomColumns($customerId, $optParams = [])
  {
    $params = ['customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleAdsSearchads360V0ServicesListCustomColumnsResponse::class);
  }
}


class_alias(CustomersCustomColumns::class, 'Google_Service_SA360_Resource_CustomersCustomColumns');
