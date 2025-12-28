<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1Dependency;
use Google\Service\APIhub\GoogleCloudApihubV1ListDependenciesResponse;


class ProjectsLocationsDependencies extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Dependency $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Dependency::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ApihubEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1Dependency::class);
  }
  
  public function listProjectsLocationsDependencies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListDependenciesResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1Dependency $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1Dependency::class);
  }
}


class_alias(ProjectsLocationsDependencies::class, 'Google_Service_APIhub_Resource_ProjectsLocationsDependencies');
