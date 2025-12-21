<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Customer;


class Customers extends \Google\Service\Resource
{
  
  public function create($merchantId, Customer $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Customer::class);
  }
}


class_alias(Customers::class, 'Google_Service_ShoppingContent_Resource_Customers');
