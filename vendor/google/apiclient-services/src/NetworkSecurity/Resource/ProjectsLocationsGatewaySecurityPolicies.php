<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\GatewaySecurityPolicy;
use Google\Service\NetworkSecurity\ListGatewaySecurityPoliciesResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsGatewaySecurityPolicies extends \Google\Service\Resource
{
  
  public function create($parent, GatewaySecurityPolicy $postBody, $optParams = [])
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
    return $this->call('get', [$params], GatewaySecurityPolicy::class);
  }
  
  public function listProjectsLocationsGatewaySecurityPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGatewaySecurityPoliciesResponse::class);
  }
  
  public function patch($name, GatewaySecurityPolicy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsGatewaySecurityPolicies::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsGatewaySecurityPolicies');
