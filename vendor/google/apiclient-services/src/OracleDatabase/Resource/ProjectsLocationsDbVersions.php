<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbVersionsResponse;


class ProjectsLocationsDbVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDbVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsDbVersions::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDbVersions');
