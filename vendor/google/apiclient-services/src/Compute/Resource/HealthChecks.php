<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\HealthCheck;
use Google\Service\Compute\HealthCheckList;
use Google\Service\Compute\HealthChecksAggregatedList;
use Google\Service\Compute\Operation;


class HealthChecks extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], HealthChecksAggregatedList::class);
  }
  
  public function delete($project, $healthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'healthCheck' => $healthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $healthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'healthCheck' => $healthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HealthCheck::class);
  }
  
  public function insert($project, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listHealthChecks($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HealthCheckList::class);
  }
  
  public function patch($project, $healthCheck, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'healthCheck' => $healthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $healthCheck, HealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'healthCheck' => $healthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(HealthChecks::class, 'Google_Service_Compute_Resource_HealthChecks');
