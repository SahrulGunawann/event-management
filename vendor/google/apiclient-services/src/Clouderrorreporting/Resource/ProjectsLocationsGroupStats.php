<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\ListGroupStatsResponse;


class ProjectsLocationsGroupStats extends \Google\Service\Resource
{
  
  public function listProjectsLocationsGroupStats($projectName, $optParams = [])
  {
    $params = ['projectName' => $projectName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupStatsResponse::class);
  }
}


class_alias(ProjectsLocationsGroupStats::class, 'Google_Service_Clouderrorreporting_Resource_ProjectsLocationsGroupStats');
