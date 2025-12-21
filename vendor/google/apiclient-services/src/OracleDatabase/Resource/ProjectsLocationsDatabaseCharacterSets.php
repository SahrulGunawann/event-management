<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDatabaseCharacterSetsResponse;


class ProjectsLocationsDatabaseCharacterSets extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDatabaseCharacterSets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDatabaseCharacterSetsResponse::class);
  }
}


class_alias(ProjectsLocationsDatabaseCharacterSets::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDatabaseCharacterSets');
