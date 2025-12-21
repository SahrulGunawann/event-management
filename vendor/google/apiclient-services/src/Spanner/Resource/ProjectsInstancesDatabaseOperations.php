<?php


namespace Google\Service\Spanner\Resource;

use Google\Service\Spanner\ListDatabaseOperationsResponse;


class ProjectsInstancesDatabaseOperations extends \Google\Service\Resource
{
  
  public function listProjectsInstancesDatabaseOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDatabaseOperationsResponse::class);
  }
}


class_alias(ProjectsInstancesDatabaseOperations::class, 'Google_Service_Spanner_Resource_ProjectsInstancesDatabaseOperations');
