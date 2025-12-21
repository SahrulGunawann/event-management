<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\DeleteSnapshotResponse;
use Google\Service\Dataflow\SendWorkerMessagesRequest;
use Google\Service\Dataflow\SendWorkerMessagesResponse;


class Projects extends \Google\Service\Resource
{
  
  public function deleteSnapshots($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('deleteSnapshots', [$params], DeleteSnapshotResponse::class);
  }
  
  public function workerMessages($projectId, SendWorkerMessagesRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('workerMessages', [$params], SendWorkerMessagesResponse::class);
  }
}


class_alias(Projects::class, 'Google_Service_Dataflow_Resource_Projects');
