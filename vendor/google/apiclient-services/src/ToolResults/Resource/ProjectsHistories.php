<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\History;
use Google\Service\ToolResults\ListHistoriesResponse;


class ProjectsHistories extends \Google\Service\Resource
{
  
  public function create($projectId, History $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], History::class);
  }
  
  public function get($projectId, $historyId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], History::class);
  }
  
  public function listProjectsHistories($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHistoriesResponse::class);
  }
}


class_alias(ProjectsHistories::class, 'Google_Service_ToolResults_Resource_ProjectsHistories');
