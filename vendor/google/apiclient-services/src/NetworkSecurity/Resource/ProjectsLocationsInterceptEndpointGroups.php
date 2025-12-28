<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\InterceptEndpointGroup;
use Google\Service\NetworkSecurity\ListInterceptEndpointGroupsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsInterceptEndpointGroups extends \Google\Service\Resource
{
  
  public function create($parent, InterceptEndpointGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], InterceptEndpointGroup::class);
  }
  
  public function listProjectsLocationsInterceptEndpointGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInterceptEndpointGroupsResponse::class);
  }
  
  public function patch($name, InterceptEndpointGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsInterceptEndpointGroups::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsInterceptEndpointGroups');
