<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListContinuousTestResultsResponse;


class ProjectsLocationsAgentsEnvironmentsContinuousTestResults extends \Google\Service\Resource
{
  
  public function listProjectsLocationsAgentsEnvironmentsContinuousTestResults($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListContinuousTestResultsResponse::class);
  }
}


class_alias(ProjectsLocationsAgentsEnvironmentsContinuousTestResults::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsEnvironmentsContinuousTestResults');
