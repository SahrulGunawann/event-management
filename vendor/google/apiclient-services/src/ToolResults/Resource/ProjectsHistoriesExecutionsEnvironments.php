<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\Environment;
use Google\Service\ToolResults\ListEnvironmentsResponse;


class ProjectsHistoriesExecutionsEnvironments extends \Google\Service\Resource
{
  
  public function get($projectId, $historyId, $executionId, $environmentId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'environmentId' => $environmentId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Environment::class);
  }
  
  public function listProjectsHistoriesExecutionsEnvironments($projectId, $historyId, $executionId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEnvironmentsResponse::class);
  }
}


class_alias(ProjectsHistoriesExecutionsEnvironments::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutionsEnvironments');
