<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\ListSnapshotsResponse;


class ProjectsLocationsJobsSnapshots extends \Google\Service\Resource
{
  
  public function listProjectsLocationsJobsSnapshots($projectId, $location, $jobId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSnapshotsResponse::class);
  }
}


class_alias(ProjectsLocationsJobsSnapshots::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsJobsSnapshots');
