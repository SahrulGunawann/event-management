<?php


namespace Google\Service\GKEHub\Resource;

use Google\Service\GKEHub\ListMembershipBindingsResponse;
use Google\Service\GKEHub\MembershipBinding;
use Google\Service\GKEHub\Operation;


class ProjectsLocationsMembershipsBindings extends \Google\Service\Resource
{
  
  public function create($parent, MembershipBinding $postBody, $optParams = [])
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
    return $this->call('get', [$params], MembershipBinding::class);
  }
  
  public function listProjectsLocationsMembershipsBindings($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMembershipBindingsResponse::class);
  }
  
  public function patch($name, MembershipBinding $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMembershipsBindings::class, 'Google_Service_GKEHub_Resource_ProjectsLocationsMembershipsBindings');
