<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\Datastore;
use Google\Service\VMwareEngine\ListDatastoresResponse;
use Google\Service\VMwareEngine\Operation;


class ProjectsLocationsDatastores extends \Google\Service\Resource
{
  
  public function create($parent, Datastore $postBody, $optParams = [])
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
    return $this->call('get', [$params], Datastore::class);
  }
  
  public function listProjectsLocationsDatastores($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDatastoresResponse::class);
  }
  
  public function patch($name, Datastore $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsDatastores::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsDatastores');
