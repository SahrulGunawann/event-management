<?php


namespace Google\Service\ToolResults\Resource;

use Google\Service\ToolResults\ProjectSettings;


class Projects extends \Google\Service\Resource
{
  
  public function getSettings($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('getSettings', [$params], ProjectSettings::class);
  }
  
  public function initializeSettings($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('initializeSettings', [$params], ProjectSettings::class);
  }
}


class_alias(Projects::class, 'Google_Service_ToolResults_Resource_Projects');
