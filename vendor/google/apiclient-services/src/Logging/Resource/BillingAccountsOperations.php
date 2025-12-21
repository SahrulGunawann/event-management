<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\Operation;


class BillingAccountsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(BillingAccountsOperations::class, 'Google_Service_Logging_Resource_BillingAccountsOperations');
