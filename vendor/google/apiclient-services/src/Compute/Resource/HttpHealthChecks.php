<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\HttpHealthCheck;
use Google\Service\Compute\HttpHealthCheckList;
use Google\Service\Compute\Operation;


class HttpHealthChecks extends \Google\Service\Resource
{
  
  public function delete($project, $httpHealthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'httpHealthCheck' => $httpHealthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $httpHealthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'httpHealthCheck' => $httpHealthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HttpHealthCheck::class);
  }
  
  public function insert($project, HttpHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listHttpHealthChecks($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpHealthCheckList::class);
  }
  
  public function patch($project, $httpHealthCheck, HttpHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'httpHealthCheck' => $httpHealthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $httpHealthCheck, HttpHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'httpHealthCheck' => $httpHealthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(HttpHealthChecks::class, 'Google_Service_Compute_Resource_HttpHealthChecks');
