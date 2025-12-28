<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbServersResponse;


class ProjectsLocationsCloudExadataInfrastructuresDbServers extends \Google\Service\Resource
{
  
  public function listProjectsLocationsCloudExadataInfrastructuresDbServers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbServersResponse::class);
  }
}


class_alias(ProjectsLocationsCloudExadataInfrastructuresDbServers::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsCloudExadataInfrastructuresDbServers');
