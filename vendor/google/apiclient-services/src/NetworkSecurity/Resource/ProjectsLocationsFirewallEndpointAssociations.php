<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\FirewallEndpointAssociation;
use Google\Service\NetworkSecurity\ListFirewallEndpointAssociationsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsFirewallEndpointAssociations extends \Google\Service\Resource
{
  
  public function create($parent, FirewallEndpointAssociation $postBody, $optParams = [])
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
    return $this->call('get', [$params], FirewallEndpointAssociation::class);
  }
  
  public function listProjectsLocationsFirewallEndpointAssociations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFirewallEndpointAssociationsResponse::class);
  }
  
  public function patch($name, FirewallEndpointAssociation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsFirewallEndpointAssociations::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsFirewallEndpointAssociations');
