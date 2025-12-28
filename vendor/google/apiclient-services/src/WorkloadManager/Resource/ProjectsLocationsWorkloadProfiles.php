<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\ListWorkloadProfilesResponse;
use Google\Service\WorkloadManager\WorkloadProfile;


class ProjectsLocationsWorkloadProfiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WorkloadProfile::class);
  }
  
  public function listProjectsLocationsWorkloadProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWorkloadProfilesResponse::class);
  }
}


class_alias(ProjectsLocationsWorkloadProfiles::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsWorkloadProfiles');
