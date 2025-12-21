<?php


namespace Google\Service\FirebaseAppHosting\Resource;

use Google\Service\FirebaseAppHosting\Backend;
use Google\Service\FirebaseAppHosting\ListBackendsResponse;
use Google\Service\FirebaseAppHosting\Operation;


class ProjectsLocationsBackends extends \Google\Service\Resource
{
  
  public function create($parent, Backend $postBody, $optParams = [])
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
    return $this->call('get', [$params], Backend::class);
  }
  
  public function listProjectsLocationsBackends($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackendsResponse::class);
  }
  
  public function patch($name, Backend $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackends::class, 'Google_Service_FirebaseAppHosting_Resource_ProjectsLocationsBackends');
