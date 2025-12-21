<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\ConnectCluster;
use Google\Service\ManagedKafka\ListConnectClustersResponse;
use Google\Service\ManagedKafka\Operation;


class ProjectsLocationsConnectClusters extends \Google\Service\Resource
{
  
  public function create($parent, ConnectCluster $postBody, $optParams = [])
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
    return $this->call('get', [$params], ConnectCluster::class);
  }
  
  public function listProjectsLocationsConnectClusters($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConnectClustersResponse::class);
  }
  
  public function patch($name, ConnectCluster $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsConnectClusters::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsConnectClusters');
