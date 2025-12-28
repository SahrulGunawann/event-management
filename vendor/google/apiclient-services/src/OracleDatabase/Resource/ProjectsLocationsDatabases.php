<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\Database;
use Google\Service\OracleDatabase\ListDatabasesResponse;


class ProjectsLocationsDatabases extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Database::class);
  }
  
  public function listProjectsLocationsDatabases($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDatabasesResponse::class);
  }
}


class_alias(ProjectsLocationsDatabases::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDatabases');
