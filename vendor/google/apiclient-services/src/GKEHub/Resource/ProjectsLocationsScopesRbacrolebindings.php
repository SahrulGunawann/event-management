<?php


namespace Google\Service\GKEHub\Resource;

use Google\Service\GKEHub\ListScopeRBACRoleBindingsResponse;
use Google\Service\GKEHub\Operation;
use Google\Service\GKEHub\RBACRoleBinding;


class ProjectsLocationsScopesRbacrolebindings extends \Google\Service\Resource
{
  
  public function create($parent, RBACRoleBinding $postBody, $optParams = [])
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
    return $this->call('get', [$params], RBACRoleBinding::class);
  }
  
  public function listProjectsLocationsScopesRbacrolebindings($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScopeRBACRoleBindingsResponse::class);
  }
  
  public function patch($name, RBACRoleBinding $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsScopesRbacrolebindings::class, 'Google_Service_GKEHub_Resource_ProjectsLocationsScopesRbacrolebindings');
