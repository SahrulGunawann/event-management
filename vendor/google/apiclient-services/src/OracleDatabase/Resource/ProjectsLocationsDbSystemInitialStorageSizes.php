<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbSystemInitialStorageSizesResponse;


class ProjectsLocationsDbSystemInitialStorageSizes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDbSystemInitialStorageSizes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbSystemInitialStorageSizesResponse::class);
  }
}


class_alias(ProjectsLocationsDbSystemInitialStorageSizes::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDbSystemInitialStorageSizes');
