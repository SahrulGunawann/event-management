<?php


namespace Google\Service\NetworkServices\Resource;

use Google\Service\NetworkServices\LbEdgeExtension;
use Google\Service\NetworkServices\ListLbEdgeExtensionsResponse;
use Google\Service\NetworkServices\Operation;


class ProjectsLocationsLbEdgeExtensions extends \Google\Service\Resource
{
  
  public function create($parent, LbEdgeExtension $postBody, $optParams = [])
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
    return $this->call('get', [$params], LbEdgeExtension::class);
  }
  
  public function listProjectsLocationsLbEdgeExtensions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLbEdgeExtensionsResponse::class);
  }
  
  public function patch($name, LbEdgeExtension $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsLbEdgeExtensions::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsLbEdgeExtensions');
