<?php


namespace Google\Service\Speech\Resource;

use Google\Service\Speech\ListOperationsResponse;
use Google\Service\Speech\Operation;


class Operations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listOperations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(Operations::class, 'Google_Service_Speech_Resource_Operations');
