<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\DeleteEventsResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function deleteEvents($projectName, $optParams = [])
  {
    $params = ['projectName' => $projectName];
    $params = array_merge($params, $optParams);
    return $this->call('deleteEvents', [$params], DeleteEventsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Clouderrorreporting_Resource_ProjectsLocations');
