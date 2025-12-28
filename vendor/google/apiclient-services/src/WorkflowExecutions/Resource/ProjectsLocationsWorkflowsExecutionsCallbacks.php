<?php


namespace Google\Service\WorkflowExecutions\Resource;

use Google\Service\WorkflowExecutions\ListCallbacksResponse;


class ProjectsLocationsWorkflowsExecutionsCallbacks extends \Google\Service\Resource
{
  
  public function listProjectsLocationsWorkflowsExecutionsCallbacks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCallbacksResponse::class);
  }
}


class_alias(ProjectsLocationsWorkflowsExecutionsCallbacks::class, 'Google_Service_WorkflowExecutions_Resource_ProjectsLocationsWorkflowsExecutionsCallbacks');
