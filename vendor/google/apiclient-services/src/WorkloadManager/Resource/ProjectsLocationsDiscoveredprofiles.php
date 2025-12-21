<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\ListDiscoveredProfilesResponse;


class ProjectsLocationsDiscoveredprofiles extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDiscoveredprofiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDiscoveredProfilesResponse::class);
  }
}


class_alias(ProjectsLocationsDiscoveredprofiles::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsDiscoveredprofiles');
