<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ProjectSettings;


class Projects extends \Google\Service\Resource
{
  
  public function getProjectSettings($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getProjectSettings', [$params], ProjectSettings::class);
  }
  
  public function updateProjectSettings($name, ProjectSettings $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateProjectSettings', [$params], ProjectSettings::class);
  }
}


class_alias(Projects::class, 'Google_Service_ArtifactRegistry_Resource_Projects');
