<?php


namespace Google\Service\SA360\Resource;

use Google\Service\SA360\GoogleAdsSearchads360V0ServicesListAccessibleCustomersResponse;


class Customers extends \Google\Service\Resource
{
  
  public function listAccessibleCustomers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listAccessibleCustomers', [$params], GoogleAdsSearchads360V0ServicesListAccessibleCustomersResponse::class);
  }
}


class_alias(Customers::class, 'Google_Service_SA360_Resource_Customers');
