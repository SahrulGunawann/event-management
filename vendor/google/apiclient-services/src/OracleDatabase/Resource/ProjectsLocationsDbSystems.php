<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\DbSystem;
use Google\Service\OracleDatabase\ListDbSystemsResponse;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsDbSystems extends \Google\Service\Resource
{
  
  public function create($parent, DbSystem $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DbSystem::class);
  }
  
  public function listProjectsLocationsDbSystems($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbSystemsResponse::class);
  }
}


class_alias(ProjectsLocationsDbSystems::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDbSystems');
