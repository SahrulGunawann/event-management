<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ExadbVmCluster;
use Google\Service\OracleDatabase\ListExadbVmClustersResponse;
use Google\Service\OracleDatabase\Operation;
use Google\Service\OracleDatabase\RemoveVirtualMachineExadbVmClusterRequest;


class ProjectsLocationsExadbVmClusters extends \Google\Service\Resource
{
  
  public function create($parent, ExadbVmCluster $postBody, $optParams = [])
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
    return $this->call('get', [$params], ExadbVmCluster::class);
  }
  
  public function listProjectsLocationsExadbVmClusters($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExadbVmClustersResponse::class);
  }
  
  public function patch($name, ExadbVmCluster $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function removeVirtualMachine($name, RemoveVirtualMachineExadbVmClusterRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeVirtualMachine', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsExadbVmClusters::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsExadbVmClusters');
