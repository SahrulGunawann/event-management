<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\ListJobMessagesResponse;


class ProjectsJobsMessages extends \Google\Service\Resource
{
  
  public function listProjectsJobsMessages($projectId, $jobId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'jobId' => $jobId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListJobMessagesResponse::class);
  }
}


class_alias(ProjectsJobsMessages::class, 'Google_Service_Dataflow_Resource_ProjectsJobsMessages');
