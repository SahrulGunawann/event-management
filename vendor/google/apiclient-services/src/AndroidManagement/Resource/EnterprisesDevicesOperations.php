<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\AndroidmanagementEmpty;
use Google\Service\AndroidManagement\ListOperationsResponse;
use Google\Service\AndroidManagement\Operation;


class EnterprisesDevicesOperations extends \Google\Service\Resource
{
  
  public function cancel($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], AndroidmanagementEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listEnterprisesDevicesOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(EnterprisesDevicesOperations::class, 'Google_Service_AndroidManagement_Resource_EnterprisesDevicesOperations');
