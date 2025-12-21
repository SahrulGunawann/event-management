<?php


namespace Google\Service\CloudRedis\Resource;

use Google\Service\CloudRedis\BackupCollection;
use Google\Service\CloudRedis\ListBackupCollectionsResponse;


class ProjectsLocationsBackupCollections extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BackupCollection::class);
  }
  
  public function listProjectsLocationsBackupCollections($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupCollectionsResponse::class);
  }
}


class_alias(ProjectsLocationsBackupCollections::class, 'Google_Service_CloudRedis_Resource_ProjectsLocationsBackupCollections');
