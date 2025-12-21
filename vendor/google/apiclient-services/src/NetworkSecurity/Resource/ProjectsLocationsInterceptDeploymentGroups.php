<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\InterceptDeploymentGroup;
use Google\Service\NetworkSecurity\ListInterceptDeploymentGroupsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsInterceptDeploymentGroups extends \Google\Service\Resource
{
  
  public function create($parent, InterceptDeploymentGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], InterceptDeploymentGroup::class);
  }
  
  public function listProjectsLocationsInterceptDeploymentGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInterceptDeploymentGroupsResponse::class);
  }
  
  public function patch($name, InterceptDeploymentGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsInterceptDeploymentGroups::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsInterceptDeploymentGroups');
