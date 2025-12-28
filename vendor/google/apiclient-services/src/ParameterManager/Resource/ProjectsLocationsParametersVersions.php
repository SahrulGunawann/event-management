<?php


namespace Google\Service\ParameterManager\Resource;

use Google\Service\ParameterManager\ListParameterVersionsResponse;
use Google\Service\ParameterManager\ParameterVersion;
use Google\Service\ParameterManager\ParametermanagerEmpty;
use Google\Service\ParameterManager\RenderParameterVersionResponse;


class ProjectsLocationsParametersVersions extends \Google\Service\Resource
{
  
  public function create($parent, ParameterVersion $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ParameterVersion::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ParametermanagerEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ParameterVersion::class);
  }
  
  public function listProjectsLocationsParametersVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListParameterVersionsResponse::class);
  }
  
  public function patch($name, ParameterVersion $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ParameterVersion::class);
  }
  
  public function render($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('render', [$params], RenderParameterVersionResponse::class);
  }
}


class_alias(ProjectsLocationsParametersVersions::class, 'Google_Service_ParameterManager_Resource_ProjectsLocationsParametersVersions');
