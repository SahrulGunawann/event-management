<?php


namespace Google\Service\CloudSourceRepositories\Resource;

use Google\Service\CloudSourceRepositories\ProjectConfig;
use Google\Service\CloudSourceRepositories\UpdateProjectConfigRequest;


class Projects extends \Google\Service\Resource
{
  
  public function getConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getConfig', [$params], ProjectConfig::class);
  }
  
  public function updateConfig($name, UpdateProjectConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateConfig', [$params], ProjectConfig::class);
  }
}


class_alias(Projects::class, 'Google_Service_CloudSourceRepositories_Resource_Projects');
