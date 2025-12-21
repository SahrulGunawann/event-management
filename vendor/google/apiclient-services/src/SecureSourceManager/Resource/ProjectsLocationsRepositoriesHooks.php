<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\Hook;
use Google\Service\SecureSourceManager\ListHooksResponse;
use Google\Service\SecureSourceManager\Operation;


class ProjectsLocationsRepositoriesHooks extends \Google\Service\Resource
{
  
  public function create($parent, Hook $postBody, $optParams = [])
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
    return $this->call('get', [$params], Hook::class);
  }
  
  public function listProjectsLocationsRepositoriesHooks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHooksResponse::class);
  }
  
  public function patch($name, Hook $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesHooks::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesHooks');
