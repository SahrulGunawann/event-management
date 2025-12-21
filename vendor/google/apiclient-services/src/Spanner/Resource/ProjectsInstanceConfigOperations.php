<?php


namespace Google\Service\Spanner\Resource;

use Google\Service\Spanner\ListInstanceConfigOperationsResponse;


class ProjectsInstanceConfigOperations extends \Google\Service\Resource
{
  
  public function listProjectsInstanceConfigOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInstanceConfigOperationsResponse::class);
  }
}


class_alias(ProjectsInstanceConfigOperations::class, 'Google_Service_Spanner_Resource_ProjectsInstanceConfigOperations');
