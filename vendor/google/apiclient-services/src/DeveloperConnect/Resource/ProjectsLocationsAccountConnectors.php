<?php


namespace Google\Service\DeveloperConnect\Resource;

use Google\Service\DeveloperConnect\AccountConnector;
use Google\Service\DeveloperConnect\ListAccountConnectorsResponse;
use Google\Service\DeveloperConnect\Operation;


class ProjectsLocationsAccountConnectors extends \Google\Service\Resource
{
  
  public function create($parent, AccountConnector $postBody, $optParams = [])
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
    return $this->call('get', [$params], AccountConnector::class);
  }
  
  public function listProjectsLocationsAccountConnectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountConnectorsResponse::class);
  }
  
  public function patch($name, AccountConnector $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsAccountConnectors::class, 'Google_Service_DeveloperConnect_Resource_ProjectsLocationsAccountConnectors');
