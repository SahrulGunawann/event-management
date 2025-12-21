<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\HostGroup;
use Google\Service\NetAppFiles\ListHostGroupsResponse;
use Google\Service\NetAppFiles\Operation;


class ProjectsLocationsHostGroups extends \Google\Service\Resource
{
  
  public function create($parent, HostGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], HostGroup::class);
  }
  
  public function listProjectsLocationsHostGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHostGroupsResponse::class);
  }
  
  public function patch($name, HostGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsHostGroups::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsHostGroups');
