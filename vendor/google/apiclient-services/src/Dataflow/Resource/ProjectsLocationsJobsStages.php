<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\StageExecutionDetails;


class ProjectsLocationsJobsStages extends \Google\Service\Resource
{
  
  public function getExecutionDetails($projectId, $location, $jobId, $stageId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'stageId' => $stageId];
    $params = array_merge($params, $optParams);
    return $this->call('getExecutionDetails', [$params], StageExecutionDetails::class);
  }
}


class_alias(ProjectsLocationsJobsStages::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsJobsStages');
