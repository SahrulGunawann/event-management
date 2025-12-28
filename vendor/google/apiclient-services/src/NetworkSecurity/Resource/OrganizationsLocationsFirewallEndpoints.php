<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\FirewallEndpoint;
use Google\Service\NetworkSecurity\ListFirewallEndpointsResponse;
use Google\Service\NetworkSecurity\Operation;


class OrganizationsLocationsFirewallEndpoints extends \Google\Service\Resource
{
  
  public function create($parent, FirewallEndpoint $postBody, $optParams = [])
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
    return $this->call('get', [$params], FirewallEndpoint::class);
  }
  
  public function listOrganizationsLocationsFirewallEndpoints($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFirewallEndpointsResponse::class);
  }
  
  public function patch($name, FirewallEndpoint $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocationsFirewallEndpoints::class, 'Google_Service_NetworkSecurity_Resource_OrganizationsLocationsFirewallEndpoints');
