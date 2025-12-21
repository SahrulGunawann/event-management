<?php


namespace Google\Service\NetworkServices\Resource;

use Google\Service\NetworkServices\AuthzExtension;
use Google\Service\NetworkServices\ListAuthzExtensionsResponse;
use Google\Service\NetworkServices\Operation;


class ProjectsLocationsAuthzExtensions extends \Google\Service\Resource
{
  
  public function create($parent, AuthzExtension $postBody, $optParams = [])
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
    return $this->call('get', [$params], AuthzExtension::class);
  }
  
  public function listProjectsLocationsAuthzExtensions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthzExtensionsResponse::class);
  }
  
  public function patch($name, AuthzExtension $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsAuthzExtensions::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsAuthzExtensions');
