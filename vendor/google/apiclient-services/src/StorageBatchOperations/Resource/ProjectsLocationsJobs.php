<?php


namespace Google\Service\StorageBatchOperations\Resource;

use Google\Service\StorageBatchOperations\CancelJobRequest;
use Google\Service\StorageBatchOperations\CancelJobResponse;
use Google\Service\StorageBatchOperations\Job;
use Google\Service\StorageBatchOperations\ListJobsResponse;
use Google\Service\StorageBatchOperations\Operation;
use Google\Service\StorageBatchOperations\StoragebatchoperationsEmpty;


class ProjectsLocationsJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelJobResponse::class);
  }
  
  public function create($parent, Job $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], StoragebatchoperationsEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Job::class);
  }
  
  public function listProjectsLocationsJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListJobsResponse::class);
  }
}


class_alias(ProjectsLocationsJobs::class, 'Google_Service_StorageBatchOperations_Resource_ProjectsLocationsJobs');
