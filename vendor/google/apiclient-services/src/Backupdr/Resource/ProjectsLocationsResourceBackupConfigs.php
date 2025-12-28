<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\ListResourceBackupConfigsResponse;


class ProjectsLocationsResourceBackupConfigs extends \Google\Service\Resource
{
  
  public function listProjectsLocationsResourceBackupConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResourceBackupConfigsResponse::class);
  }
}


class_alias(ProjectsLocationsResourceBackupConfigs::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsResourceBackupConfigs');
