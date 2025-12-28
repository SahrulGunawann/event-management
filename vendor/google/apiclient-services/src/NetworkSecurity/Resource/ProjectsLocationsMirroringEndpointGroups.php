<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\ListMirroringEndpointGroupsResponse;
use Google\Service\NetworkSecurity\MirroringEndpointGroup;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsMirroringEndpointGroups extends \Google\Service\Resource
{
  
  public function create($parent, MirroringEndpointGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], MirroringEndpointGroup::class);
  }
  
  public function listProjectsLocationsMirroringEndpointGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMirroringEndpointGroupsResponse::class);
  }
  
  public function patch($name, MirroringEndpointGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMirroringEndpointGroups::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsMirroringEndpointGroups');
