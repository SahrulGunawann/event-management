<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\Operation;


class SdfuploadtasksOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(SdfuploadtasksOperations::class, 'Google_Service_DisplayVideo_Resource_SdfuploadtasksOperations');
