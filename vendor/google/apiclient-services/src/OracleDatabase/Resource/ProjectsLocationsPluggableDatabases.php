<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListPluggableDatabasesResponse;
use Google\Service\OracleDatabase\PluggableDatabase;


class ProjectsLocationsPluggableDatabases extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PluggableDatabase::class);
  }
  
  public function listProjectsLocationsPluggableDatabases($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPluggableDatabasesResponse::class);
  }
}


class_alias(ProjectsLocationsPluggableDatabases::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsPluggableDatabases');
