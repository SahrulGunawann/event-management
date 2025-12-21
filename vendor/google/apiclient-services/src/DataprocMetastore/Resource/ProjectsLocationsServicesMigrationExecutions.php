<?php


namespace Google\Service\DataprocMetastore\Resource;

use Google\Service\DataprocMetastore\ListMigrationExecutionsResponse;
use Google\Service\DataprocMetastore\MigrationExecution;
use Google\Service\DataprocMetastore\Operation;


class ProjectsLocationsServicesMigrationExecutions extends \Google\Service\Resource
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
    return $this->call('get', [$params], MigrationExecution::class);
  }
  
  public function listProjectsLocationsServicesMigrationExecutions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMigrationExecutionsResponse::class);
  }
}


class_alias(ProjectsLocationsServicesMigrationExecutions::class, 'Google_Service_DataprocMetastore_Resource_ProjectsLocationsServicesMigrationExecutions');
