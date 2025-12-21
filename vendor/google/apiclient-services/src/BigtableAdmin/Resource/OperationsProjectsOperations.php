<?php


namespace Google\Service\BigtableAdmin\Resource;

use Google\Service\BigtableAdmin\ListOperationsResponse;


class OperationsProjectsOperations extends \Google\Service\Resource
{
  
  public function listOperationsProjectsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(OperationsProjectsOperations::class, 'Google_Service_BigtableAdmin_Resource_OperationsProjectsOperations');
