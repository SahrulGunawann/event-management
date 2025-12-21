<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\ListOperationsResponse;
use Google\Service\Appengine\Operation;


class AppsOperations extends \Google\Service\Resource
{
  
  public function get($appsId, $operationsId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'operationsId' => $operationsId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listAppsOperations($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(AppsOperations::class, 'Google_Service_Appengine_Resource_AppsOperations');
