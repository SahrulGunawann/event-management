<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\ListExecutionResultsResponse;


class ProjectsLocationsEvaluationsExecutionsResults extends \Google\Service\Resource
{
  
  public function listProjectsLocationsEvaluationsExecutionsResults($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExecutionResultsResponse::class);
  }
}


class_alias(ProjectsLocationsEvaluationsExecutionsResults::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsEvaluationsExecutionsResults');
