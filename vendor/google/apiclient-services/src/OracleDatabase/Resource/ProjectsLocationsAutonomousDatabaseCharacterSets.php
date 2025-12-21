<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListAutonomousDatabaseCharacterSetsResponse;


class ProjectsLocationsAutonomousDatabaseCharacterSets extends \Google\Service\Resource
{
  
  public function listProjectsLocationsAutonomousDatabaseCharacterSets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAutonomousDatabaseCharacterSetsResponse::class);
  }
}


class_alias(ProjectsLocationsAutonomousDatabaseCharacterSets::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsAutonomousDatabaseCharacterSets');
