<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\HttpsHealthCheck;
use Google\Service\Compute\HttpsHealthCheckList;
use Google\Service\Compute\Operation;


class HttpsHealthChecks extends \Google\Service\Resource
{
  
  public function delete($project, $httpsHealthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'httpsHealthCheck' => $httpsHealthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $httpsHealthCheck, $optParams = [])
  {
    $params = ['project' => $project, 'httpsHealthCheck' => $httpsHealthCheck];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HttpsHealthCheck::class);
  }
  
  public function insert($project, HttpsHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listHttpsHealthChecks($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpsHealthCheckList::class);
  }
  
  public function patch($project, $httpsHealthCheck, HttpsHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'httpsHealthCheck' => $httpsHealthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $httpsHealthCheck, HttpsHealthCheck $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'httpsHealthCheck' => $httpsHealthCheck, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(HttpsHealthChecks::class, 'Google_Service_Compute_Resource_HttpsHealthChecks');
