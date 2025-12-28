<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\BackupPlanRevision;
use Google\Service\Backupdr\ListBackupPlanRevisionsResponse;


class ProjectsLocationsBackupPlansRevisions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BackupPlanRevision::class);
  }
  
  public function listProjectsLocationsBackupPlansRevisions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupPlanRevisionsResponse::class);
  }
}


class_alias(ProjectsLocationsBackupPlansRevisions::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsBackupPlansRevisions');
