<?php


namespace Google\Service\WorkflowExecutions\Resource;

use Google\Service\WorkflowExecutions\Execution;
use Google\Service\WorkflowExecutions\TriggerPubsubExecutionRequest;


class ProjectsLocationsWorkflows extends \Google\Service\Resource
{
  
  public function triggerPubsubExecution($workflow, TriggerPubsubExecutionRequest $postBody, $optParams = [])
  {
    $params = ['workflow' => $workflow, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('triggerPubsubExecution', [$params], Execution::class);
  }
}


class_alias(ProjectsLocationsWorkflows::class, 'Google_Service_WorkflowExecutions_Resource_ProjectsLocationsWorkflows');
