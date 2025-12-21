<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\ListOperationsResponse;


class OperationsLro extends \Google\Service\Resource
{
  
  public function listOperationsLro($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(OperationsLro::class, 'Google_Service_CloudSearch_Resource_OperationsLro');
