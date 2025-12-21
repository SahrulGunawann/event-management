<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\ListMirroringDeploymentsResponse;
use Google\Service\NetworkSecurity\MirroringDeployment;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsMirroringDeployments extends \Google\Service\Resource
{
  
  public function create($parent, MirroringDeployment $postBody, $optParams = [])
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
    return $this->call('get', [$params], MirroringDeployment::class);
  }
  
  public function listProjectsLocationsMirroringDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMirroringDeploymentsResponse::class);
  }
  
  public function patch($name, MirroringDeployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMirroringDeployments::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsMirroringDeployments');
