<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\HealthCheck;
use Google\Service\Compute\HealthCheckList;
use Google\Service\Compute\Operation;


class RegionHealthChecks extends \Google\Service\Resource
{
  
  public function delete($project, $region, $healthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheck' => $healthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $healthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheck' => $healthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HealthCheck::class);
  }
  
  public function insert($project, $region, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionHealthChecks($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HealthCheckList::class);
  }
  
  public function patch($project, $region, $healthCheck, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheck' => $healthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $region, $healthCheck, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'healthCheck' => $healthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(RegionHealthChecks::class, 'Google_Service_Compute_Resource_RegionHealthChecks');
