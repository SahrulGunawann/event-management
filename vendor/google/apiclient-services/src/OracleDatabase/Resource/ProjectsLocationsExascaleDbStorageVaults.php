<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ExascaleDbStorageVault;
use Google\Service\OracleDatabase\ListExascaleDbStorageVaultsResponse;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsExascaleDbStorageVaults extends \Google\Service\Resource
{
  
  public function create($parent, ExascaleDbStorageVault $postBody, $optParams = [])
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
    return $this->call('get', [$params], ExascaleDbStorageVault::class);
  }
  
  public function listProjectsLocationsExascaleDbStorageVaults($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExascaleDbStorageVaultsResponse::class);
  }
}


class_alias(ProjectsLocationsExascaleDbStorageVaults::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsExascaleDbStorageVaults');
