<?php


namespace Google\Service\CloudRedis\Resource;

use Google\Service\CloudRedis\ListOperationsResponse;
use Google\Service\CloudRedis\Operation;
use Google\Service\CloudRedis\RedisEmpty;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], RedisEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], RedisEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_CloudRedis_Resource_ProjectsLocationsOperations');
