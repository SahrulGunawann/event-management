<?php


namespace Google\Service\GKEHub\Resource;

use Google\Service\GKEHub\GkehubNamespace;
use Google\Service\GKEHub\ListScopeNamespacesResponse;
use Google\Service\GKEHub\Operation;


class ProjectsLocationsScopesNamespaces extends \Google\Service\Resource
{
  
  public function create($parent, GkehubNamespace $postBody, $optParams = [])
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
    return $this->call('get', [$params], GkehubNamespace::class);
  }
  
  public function listProjectsLocationsScopesNamespaces($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScopeNamespacesResponse::class);
  }
  
  public function patch($name, GkehubNamespace $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsScopesNamespaces::class, 'Google_Service_GKEHub_Resource_ProjectsLocationsScopesNamespaces');
