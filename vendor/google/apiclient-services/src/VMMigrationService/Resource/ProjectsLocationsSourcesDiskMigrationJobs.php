<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\CancelDiskMigrationJobRequest;
use Google\Service\VMMigrationService\DiskMigrationJob;
use Google\Service\VMMigrationService\ListDiskMigrationJobsResponse;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\RunDiskMigrationJobRequest;


class ProjectsLocationsSourcesDiskMigrationJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelDiskMigrationJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function create($parent, DiskMigrationJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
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
    return $this->call('get', [$params], DiskMigrationJob::class);
  }
  
  public function listProjectsLocationsSourcesDiskMigrationJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDiskMigrationJobsResponse::class);
  }
  
  public function patch($name, DiskMigrationJob $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function run($name, RunDiskMigrationJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsSourcesDiskMigrationJobs::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesDiskMigrationJobs');
