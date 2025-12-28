<?php


namespace Google\Service\FirebaseAppHosting\Resource;

use Google\Service\FirebaseAppHosting\Build;
use Google\Service\FirebaseAppHosting\ListBuildsResponse;
use Google\Service\FirebaseAppHosting\Operation;


class ProjectsLocationsBackendsBuilds extends \Google\Service\Resource
{
  
  public function create($parent, Build $postBody, $optParams = [])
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
    return $this->call('get', [$params], Build::class);
  }
  
  public function listProjectsLocationsBackendsBuilds($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBuildsResponse::class);
  }
}


class_alias(ProjectsLocationsBackendsBuilds::class, 'Google_Service_FirebaseAppHosting_Resource_ProjectsLocationsBackendsBuilds');
