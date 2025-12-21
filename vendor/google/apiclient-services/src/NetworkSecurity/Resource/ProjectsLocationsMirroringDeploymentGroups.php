<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\ListMirroringDeploymentGroupsResponse;
use Google\Service\NetworkSecurity\MirroringDeploymentGroup;
use Google\Service\NetworkSecurity\Operation;


class ProjectsLocationsMirroringDeploymentGroups extends \Google\Service\Resource
{
  
  public function create($parent, MirroringDeploymentGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], MirroringDeploymentGroup::class);
  }
  
  public function listProjectsLocationsMirroringDeploymentGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMirroringDeploymentGroupsResponse::class);
  }
  
  public function patch($name, MirroringDeploymentGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMirroringDeploymentGroups::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsMirroringDeploymentGroups');
