<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListOdbNetworksResponse;
use Google\Service\OracleDatabase\OdbNetwork;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsOdbNetworks extends \Google\Service\Resource
{
  
  public function create($parent, OdbNetwork $postBody, $optParams = [])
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
    return $this->call('get', [$params], OdbNetwork::class);
  }
  
  public function listProjectsLocationsOdbNetworks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOdbNetworksResponse::class);
  }
}


class_alias(ProjectsLocationsOdbNetworks::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsOdbNetworks');
