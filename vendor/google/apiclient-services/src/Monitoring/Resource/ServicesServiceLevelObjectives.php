<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListServiceLevelObjectivesResponse;
use Google\Service\Monitoring\MonitoringEmpty;
use Google\Service\Monitoring\ServiceLevelObjective;


class ServicesServiceLevelObjectives extends \Google\Service\Resource
{
  
  public function create($parent, ServiceLevelObjective $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ServiceLevelObjective::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MonitoringEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ServiceLevelObjective::class);
  }
  
  public function listServicesServiceLevelObjectives($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServiceLevelObjectivesResponse::class);
  }
  
  public function patch($name, ServiceLevelObjective $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ServiceLevelObjective::class);
  }
}


class_alias(ServicesServiceLevelObjectives::class, 'Google_Service_Monitoring_Resource_ServicesServiceLevelObjectives');
