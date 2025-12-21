<?php


namespace Google\Service\Spanner\Resource;

use Google\Service\Spanner\ListBackupOperationsResponse;


class ProjectsInstancesBackupOperations extends \Google\Service\Resource
{
  
  public function listProjectsInstancesBackupOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupOperationsResponse::class);
  }
}


class_alias(ProjectsInstancesBackupOperations::class, 'Google_Service_Spanner_Resource_ProjectsInstancesBackupOperations');
