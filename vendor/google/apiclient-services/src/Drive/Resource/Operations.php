<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\Operation;


class Operations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(Operations::class, 'Google_Service_Drive_Resource_Operations');
