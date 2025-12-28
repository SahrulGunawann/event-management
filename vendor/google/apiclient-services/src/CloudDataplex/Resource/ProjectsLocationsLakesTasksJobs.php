<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\DataplexEmpty;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1CancelJobRequest;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1Job;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListJobsResponse;


class ProjectsLocationsLakesTasksJobs extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudDataplexV1CancelJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], DataplexEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1Job::class);
  }
  
  public function listProjectsLocationsLakesTasksJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListJobsResponse::class);
  }
}


class_alias(ProjectsLocationsLakesTasksJobs::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsLakesTasksJobs');
