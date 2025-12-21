<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\CloudVmCluster;
use Google\Service\OracleDatabase\ListCloudVmClustersResponse;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsCloudVmClusters extends \Google\Service\Resource
{
  
  public function create($parent, CloudVmCluster $postBody, $optParams = [])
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
    return $this->call('get', [$params], CloudVmCluster::class);
  }
  
  public function listProjectsLocationsCloudVmClusters($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCloudVmClustersResponse::class);
  }
}


class_alias(ProjectsLocationsCloudVmClusters::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsCloudVmClusters');
