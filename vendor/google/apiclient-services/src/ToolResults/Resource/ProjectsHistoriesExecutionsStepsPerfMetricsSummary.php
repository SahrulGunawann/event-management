<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\PerfMetricsSummary;


class ProjectsHistoriesExecutionsStepsPerfMetricsSummary extends \Google\Service\Resource
{
  
  public function create($projectId, $historyId, $executionId, $stepId, PerfMetricsSummary $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'stepId' => $stepId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], PerfMetricsSummary::class);
  }
}


class_alias(ProjectsHistoriesExecutionsStepsPerfMetricsSummary::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutionsStepsPerfMetricsSummary');
