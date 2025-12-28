<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\CancelCutoverJobRequest;
use Google\Service\VMMigrationService\CutoverJob;
use Google\Service\VMMigrationService\ListCutoverJobsResponse;
use Google\Service\VMMigrationService\Operation;


class ProjectsLocationsSourcesMigratingVmsCutoverJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelCutoverJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function create($parent, CutoverJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CutoverJob::class);
  }
  
  public function listProjectsLocationsSourcesMigratingVmsCutoverJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCutoverJobsResponse::class);
  }
}


class_alias(ProjectsLocationsSourcesMigratingVmsCutoverJobs::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesMigratingVmsCutoverJobs');
