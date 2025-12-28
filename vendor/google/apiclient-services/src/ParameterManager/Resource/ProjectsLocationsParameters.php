<?php


namespace Google\Service\ParameterManager\Resource;

use Google\Service\ParameterManager\ListParametersResponse;
use Google\Service\ParameterManager\Parameter;
use Google\Service\ParameterManager\ParametermanagerEmpty;


class ProjectsLocationsParameters extends \Google\Service\Resource
{
  
  public function create($parent, Parameter $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Parameter::class);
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
    return $this->call('get', [$params], Parameter::class);
  }
  
  public function listProjectsLocationsParameters($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListParametersResponse::class);
  }
  
  public function patch($name, Parameter $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Parameter::class);
  }
}


class_alias(ProjectsLocationsParameters::class, 'Google_Service_ParameterManager_Resource_ProjectsLocationsParameters');
