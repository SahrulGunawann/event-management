<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\ListReplicationCyclesResponse;
use Google\Service\VMMigrationService\ReplicationCycle;


class ProjectsLocationsSourcesMigratingVmsReplicationCycles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReplicationCycle::class);
  }
  
  public function listProjectsLocationsSourcesMigratingVmsReplicationCycles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReplicationCyclesResponse::class);
  }
}


class_alias(ProjectsLocationsSourcesMigratingVmsReplicationCycles::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesMigratingVmsReplicationCycles');
