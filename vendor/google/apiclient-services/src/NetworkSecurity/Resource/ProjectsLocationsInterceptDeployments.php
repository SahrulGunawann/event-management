<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\InterceptDeployment;
use Google\Service\NetworkSecurity\ListInterceptDeploymentsResponse;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsInterceptDeployments extends \Google\Service\Resource
{
  
  public function create($parent, InterceptDeployment $postBody, $optParams = [])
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
    return $this->call('get', [$params], InterceptDeployment::class);
  }
  
  public function listProjectsLocationsInterceptDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInterceptDeploymentsResponse::class);
  }
  
  public function patch($name, InterceptDeployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsInterceptDeployments::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsInterceptDeployments');
