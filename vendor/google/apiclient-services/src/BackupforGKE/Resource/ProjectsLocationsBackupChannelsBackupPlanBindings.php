<?php


namespace Google\Service\BackupforGKE\Resource;

use Google\Service\BackupforGKE\BackupPlanBinding;
use Google\Service\BackupforGKE\ListBackupPlanBindingsResponse;


class ProjectsLocationsBackupChannelsBackupPlanBindings extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BackupPlanBinding::class);
  }
  
  public function listProjectsLocationsBackupChannelsBackupPlanBindings($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupPlanBindingsResponse::class);
  }
}


class_alias(ProjectsLocationsBackupChannelsBackupPlanBindings::class, 'Google_Service_BackupforGKE_Resource_ProjectsLocationsBackupChannelsBackupPlanBindings');
