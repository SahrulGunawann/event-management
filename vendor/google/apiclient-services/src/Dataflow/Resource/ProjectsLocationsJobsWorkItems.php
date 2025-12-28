<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\LeaseWorkItemRequest;
use Google\Service\Dataflow\LeaseWorkItemResponse;
use Google\Service\Dataflow\ReportWorkItemStatusRequest;
use Google\Service\Dataflow\ReportWorkItemStatusResponse;


class ProjectsLocationsJobsWorkItems extends \Google\Service\Resource
{
  
  public function lease($projectId, $location, $jobId, LeaseWorkItemRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lease', [$params], LeaseWorkItemResponse::class);
  }
  
  public function reportStatus($projectId, $location, $jobId, ReportWorkItemStatusRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportStatus', [$params], ReportWorkItemStatusResponse::class);
  }
}


class_alias(ProjectsLocationsJobsWorkItems::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsJobsWorkItems');
