<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListAutonomousDatabaseBackupsResponse;


class ProjectsLocationsAutonomousDatabaseBackups extends \Google\Service\Resource
{
  
  public function listProjectsLocationsAutonomousDatabaseBackups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAutonomousDatabaseBackupsResponse::class);
  }
}


class_alias(ProjectsLocationsAutonomousDatabaseBackups::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsAutonomousDatabaseBackups');
