<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\Execution;
use Google\Service\ToolResults\ListExecutionsResponse;


class ProjectsHistoriesExecutions extends \Google\Service\Resource
{
  
  public function create($projectId, $historyId, Execution $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Execution::class);
  }
  
  public function get($projectId, $historyId, $executionId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Execution::class);
  }
  
  public function listProjectsHistoriesExecutions($projectId, $historyId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExecutionsResponse::class);
  }
  
  public function patch($projectId, $historyId, $executionId, Execution $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Execution::class);
  }
}


class_alias(ProjectsHistoriesExecutions::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutions');
