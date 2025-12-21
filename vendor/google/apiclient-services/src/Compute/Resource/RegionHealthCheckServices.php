<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\HealthCheckService;
use Google\Service\Compute\HealthCheckServicesList;
use Google\Service\Compute\Operation;


class RegionHealthCheckServices extends \Google\Service\Resource
{
  
  public function delete($project, $region, $healthCheckService, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheckService' => $healthCheckService];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $healthCheckService, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheckService' => $healthCheckService];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HealthCheckService::class);
  }
  
  public function insert($project, $region, HealthCheckService $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionHealthCheckServices($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HealthCheckServicesList::class);
  }
  
  public function patch($project, $region, $healthCheckService, HealthCheckService $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheckService' => $healthCheckService, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(RegionHealthCheckServices::class, 'Google_Service_Compute_Resource_RegionHealthCheckServices');
