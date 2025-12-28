<?php


namespace Google\Service\BackupforGKE\Resource;

use Google\Service\BackupforGKE\ListRestorePlanBindingsResponse;
use Google\Service\BackupforGKE\RestorePlanBinding;


class ProjectsLocationsRestoreChannelsRestorePlanBindings extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RestorePlanBinding::class);
  }
  
  public function listProjectsLocationsRestoreChannelsRestorePlanBindings($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRestorePlanBindingsResponse::class);
  }
}


class_alias(ProjectsLocationsRestoreChannelsRestorePlanBindings::class, 'Google_Service_BackupforGKE_Resource_ProjectsLocationsRestoreChannelsRestorePlanBindings');
