<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\ListGroupStatsResponse;


class ProjectsGroupStats extends \Google\Service\Resource
{
  
  public function listProjectsGroupStats($projectName, $optParams = [])
  {
    $params = ['projectName' => $projectName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupStatsResponse::class);
  }
}


class_alias(ProjectsGroupStats::class, 'Google_Service_Clouderrorreporting_Resource_ProjectsGroupStats');
