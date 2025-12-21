<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\SendWorkerMessagesRequest;
use Google\Service\Dataflow\SendWorkerMessagesResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function workerMessages($projectId, $location, SendWorkerMessagesRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('workerMessages', [$params], SendWorkerMessagesResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Dataflow_Resource_ProjectsLocations');
