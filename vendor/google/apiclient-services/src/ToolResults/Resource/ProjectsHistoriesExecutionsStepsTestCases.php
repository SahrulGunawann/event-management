<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\ListTestCasesResponse;
use Google\Service\ToolResults\TestCase;


class ProjectsHistoriesExecutionsStepsTestCases extends \Google\Service\Resource
{
  
  public function get($projectId, $historyId, $executionId, $stepId, $testCaseId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'stepId' => $stepId, 'testCaseId' => $testCaseId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TestCase::class);
  }
  
  public function listProjectsHistoriesExecutionsStepsTestCases($projectId, $historyId, $executionId, $stepId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'historyId' => $historyId, 'executionId' => $executionId, 'stepId' => $stepId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTestCasesResponse::class);
  }
}


class_alias(ProjectsHistoriesExecutionsStepsTestCases::class, 'Google_Service_ToolResults_Resource_ProjectsHistoriesExecutionsStepsTestCases');
