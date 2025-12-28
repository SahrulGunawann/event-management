<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Customer as CustomerModel;


class Customers extends \Google\Service\Resource
{
  
  public function get($customerKey, $optParams = [])
  {
    $params = ['customerKey' => $customerKey];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomerModel::class);
  }
  
  public function patch($customerKey, CustomerModel $postBody, $optParams = [])
  {
    $params = ['customerKey' => $customerKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomerModel::class);
  }
  
  public function update($customerKey, CustomerModel $postBody, $optParams = [])
  {
    $params = ['customerKey' => $customerKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CustomerModel::class);
  }
}


class_alias(Customers::class, 'Google_Service_Directory_Resource_Customers');
