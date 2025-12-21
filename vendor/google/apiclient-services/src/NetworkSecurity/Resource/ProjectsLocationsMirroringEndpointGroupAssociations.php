<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\ListMirroringEndpointGroupAssociationsResponse;
use Google\Service\NetworkSecurity\MirroringEndpointGroupAssociation;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsMirroringEndpointGroupAssociations extends \Google\Service\Resource
{
  
  public function create($parent, MirroringEndpointGroupAssociation $postBody, $optParams = [])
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
    return $this->call('get', [$params], MirroringEndpointGroupAssociation::class);
  }
  
  public function listProjectsLocationsMirroringEndpointGroupAssociations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMirroringEndpointGroupAssociationsResponse::class);
  }
  
  public function patch($name, MirroringEndpointGroupAssociation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMirroringEndpointGroupAssociations::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsMirroringEndpointGroupAssociations');
