<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\DeleteEventsResponse;


class Projects extends \Google\Service\Resource
{
  
  public function deleteEvents($projectName, $optParams = [])
  {
    $params = ['projectName' => $projectName];
    $params = array_merge($params, $optParams);
    return $this->call('deleteEvents', [$params], DeleteEventsResponse::class);
  }
}


class_alias(Projects::class, 'Google_Service_Clouderrorreporting_Resource_Projects');
