<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListLoggingServersResponse;
use Google\Service\VMwareEngine\LoggingServer;
use Google\Service\VMwareEngine\Operation;


class ProjectsLocationsPrivateCloudsLoggingServers extends \Google\Service\Resource
{
  
  public function create($parent, LoggingServer $postBody, $optParams = [])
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
    return $this->call('get', [$params], LoggingServer::class);
  }
  
  public function listProjectsLocationsPrivateCloudsLoggingServers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLoggingServersResponse::class);
  }
  
  public function patch($name, LoggingServer $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsPrivateCloudsLoggingServers::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateCloudsLoggingServers');
