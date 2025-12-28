<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\WorkloadProfileHealth;


class ProjectsLocationsDiscoveredprofilesHealthes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WorkloadProfileHealth::class);
  }
}


class_alias(ProjectsLocationsDiscoveredprofilesHealthes::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsDiscoveredprofilesHealthes');
