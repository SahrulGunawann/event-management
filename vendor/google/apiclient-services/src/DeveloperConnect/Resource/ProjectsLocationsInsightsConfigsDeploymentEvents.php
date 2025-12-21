<?php


namespace Google\Service\DeveloperConnect\Resource;

use Google\Service\DeveloperConnect\DeploymentEvent;
use Google\Service\DeveloperConnect\ListDeploymentEventsResponse;


class ProjectsLocationsInsightsConfigsDeploymentEvents extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DeploymentEvent::class);
  }
  
  public function listProjectsLocationsInsightsConfigsDeploymentEvents($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeploymentEventsResponse::class);
  }
}


class_alias(ProjectsLocationsInsightsConfigsDeploymentEvents::class, 'Google_Service_DeveloperConnect_Resource_ProjectsLocationsInsightsConfigsDeploymentEvents');
