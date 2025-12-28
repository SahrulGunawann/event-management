<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListGiVersionsResponse;


class ProjectsLocationsGiVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsGiVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGiVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsGiVersions::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsGiVersions');
