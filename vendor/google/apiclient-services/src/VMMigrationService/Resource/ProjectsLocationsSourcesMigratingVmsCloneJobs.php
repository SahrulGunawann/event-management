<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\CancelCloneJobRequest;
use Google\Service\VMMigrationService\CloneJob;
use Google\Service\VMMigrationService\ListCloneJobsResponse;
use Google\Service\VMMigrationService\Operation;


class ProjectsLocationsSourcesMigratingVmsCloneJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelCloneJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function create($parent, CloneJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CloneJob::class);
  }
  
  public function listProjectsLocationsSourcesMigratingVmsCloneJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCloneJobsResponse::class);
  }
}


class_alias(ProjectsLocationsSourcesMigratingVmsCloneJobs::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesMigratingVmsCloneJobs');
