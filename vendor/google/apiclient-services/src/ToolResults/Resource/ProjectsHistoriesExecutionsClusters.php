<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\ListScreenshotClustersResponse;
use Google\Service\ToolResults\ScreenshotCluster;


class ProjectsHistoriesExecutionsClusters extends \Google\Service\Resource
{
  
  public function get($projectId, $historyId, $executionId, $clusterId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'clusterId' => $clusterId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ScreenshotCluster::class);
  }
  
  public function listProjectsHistoriesExecutionsClusters($projectId, $historyId, $executionId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScreenshotClustersResponse::class);
  }
}


class_alias(ProjectsHistoriesExecutionsClusters::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutionsClusters');
