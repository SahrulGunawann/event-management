<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\GetDebugConfigRequest;
use Google\Service\Dataflow\GetDebugConfigResponse;
use Google\Service\Dataflow\GetWorkerStacktracesRequest;
use Google\Service\Dataflow\GetWorkerStacktracesResponse;
use Google\Service\Dataflow\SendDebugCaptureRequest;
use Google\Service\Dataflow\SendDebugCaptureResponse;


class ProjectsLocationsJobsDebug extends \Google\Service\Resource
{
  
  public function getConfig($projectId, $location, $jobId, GetDebugConfigRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getConfig', [$params], GetDebugConfigResponse::class);
  }
  
  public function getWorkerStacktraces($projectId, $location, $jobId, GetWorkerStacktracesRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getWorkerStacktraces', [$params], GetWorkerStacktracesResponse::class);
  }
  
  public function sendCapture($projectId, $location, $jobId, SendDebugCaptureRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'jobId' => $jobId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('sendCapture', [$params], SendDebugCaptureResponse::class);
  }
}


class_alias(ProjectsLocationsJobsDebug::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsJobsDebug');
