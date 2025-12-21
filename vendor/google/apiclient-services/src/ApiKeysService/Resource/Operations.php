<?php


namespace Google\Service\ApiKeysService\Resource;

use Google\Service\ApiKeysService\Operation;


class Operations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(Operations::class, 'Google_Service_ApiKeysService_Resource_Operations');
