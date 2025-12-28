<?php


namespace Google\Service\CloudObservability\Resource;

use Google\Service\CloudObservability\Scope;


class ProjectsLocationsScopes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Scope::class);
  }
  
  public function patch($name, Scope $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Scope::class);
  }
}


class_alias(ProjectsLocationsScopes::class, 'Google_Service_CloudObservability_Resource_ProjectsLocationsScopes');
