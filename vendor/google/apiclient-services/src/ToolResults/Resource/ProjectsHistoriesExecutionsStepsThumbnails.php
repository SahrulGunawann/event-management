<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\ListStepThumbnailsResponse;


class ProjectsHistoriesExecutionsStepsThumbnails extends \Google\Service\Resource
{
  
  public function listProjectsHistoriesExecutionsStepsThumbnails($projectId, $historyId, $executionId, $stepId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'stepId' => $stepId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListStepThumbnailsResponse::class);
  }
}


class_alias(ProjectsHistoriesExecutionsStepsThumbnails::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutionsStepsThumbnails');
