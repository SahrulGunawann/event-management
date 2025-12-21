<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\BackendAuthenticationConfig;
use Google\Service\NetworkSecurity\ListBackendAuthenticationConfigsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsBackendAuthenticationConfigs extends \Google\Service\Resource
{
  
  public function create($parent, BackendAuthenticationConfig $postBody, $optParams = [])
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
    return $this->call('get', [$params], BackendAuthenticationConfig::class);
  }
  
  public function listProjectsLocationsBackendAuthenticationConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackendAuthenticationConfigsResponse::class);
  }
  
  public function patch($name, BackendAuthenticationConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackendAuthenticationConfigs::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsBackendAuthenticationConfigs');
