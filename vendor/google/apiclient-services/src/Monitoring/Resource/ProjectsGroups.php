<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\Group;
use Google\Service\Monitoring\ListGroupsResponse;
use Google\Service\Monitoring\MonitoringEmpty;


class ProjectsGroups extends \Google\Service\Resource
{
  
  public function create($name, Group $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Group::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MonitoringEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Group::class);
  }
  
  public function listProjectsGroups($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupsResponse::class);
  }
  
  public function update($name, Group $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Group::class);
  }
}


class_alias(ProjectsGroups::class, 'Google_Service_Monitoring_Resource_ProjectsGroups');
