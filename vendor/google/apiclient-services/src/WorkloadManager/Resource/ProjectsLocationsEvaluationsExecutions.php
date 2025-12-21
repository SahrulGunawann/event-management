<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\Execution;
use Google\Service\WorkloadManager\ListExecutionsResponse;
use Google\Service\WorkloadManager\Operation;
use Google\Service\WorkloadManager\RunEvaluationRequest;


class ProjectsLocationsEvaluationsExecutions extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Execution::class);
  }
  
  public function listProjectsLocationsEvaluationsExecutions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExecutionsResponse::class);
  }
  
  public function run($name, RunEvaluationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsEvaluationsExecutions::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsEvaluationsExecutions');
