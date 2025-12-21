<?php


namespace Google\Service\Spanner\Resource;

use Google\Service\Spanner\ListInstancePartitionOperationsResponse;


class ProjectsInstancesInstancePartitionOperations extends \Google\Service\Resource
{
  
  public function listProjectsInstancesInstancePartitionOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInstancePartitionOperationsResponse::class);
  }
}


class_alias(ProjectsInstancesInstancePartitionOperations::class, 'Google_Service_Spanner_Resource_ProjectsInstancesInstancePartitionOperations');
