<?php


namespace Google\Service\CloudAsset\Resource;

use Google\Service\CloudAsset\Operation;


class Operations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(Operations::class, 'Google_Service_CloudAsset_Resource_Operations');
