<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListMinorVersionsResponse;


class ProjectsLocationsGiVersionsMinorVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsGiVersionsMinorVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMinorVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsGiVersionsMinorVersions::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsGiVersionsMinorVersions');
