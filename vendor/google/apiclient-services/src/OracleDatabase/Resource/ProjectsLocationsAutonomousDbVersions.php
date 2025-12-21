<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListAutonomousDbVersionsResponse;


class ProjectsLocationsAutonomousDbVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsAutonomousDbVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAutonomousDbVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsAutonomousDbVersions::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsAutonomousDbVersions');
