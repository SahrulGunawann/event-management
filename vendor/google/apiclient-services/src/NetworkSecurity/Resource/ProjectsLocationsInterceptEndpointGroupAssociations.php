<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\InterceptEndpointGroupAssociation;
use Google\Service\NetworkSecurity\ListInterceptEndpointGroupAssociationsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsInterceptEndpointGroupAssociations extends \Google\Service\Resource
{
  
  public function create($parent, InterceptEndpointGroupAssociation $postBody, $optParams = [])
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
    return $this->call('get', [$params], InterceptEndpointGroupAssociation::class);
  }
  
  public function listProjectsLocationsInterceptEndpointGroupAssociations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInterceptEndpointGroupAssociationsResponse::class);
  }
  
  public function patch($name, InterceptEndpointGroupAssociation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsInterceptEndpointGroupAssociations::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsInterceptEndpointGroupAssociations');
