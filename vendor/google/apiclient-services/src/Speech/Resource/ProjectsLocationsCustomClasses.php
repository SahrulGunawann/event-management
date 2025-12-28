<?php


namespace Google\Service\Speech\Resource;

use Google\Service\Speech\CreateCustomClassRequest;
use Google\Service\Speech\CustomClass;
use Google\Service\Speech\ListCustomClassesResponse;
use Google\Service\Speech\SpeechEmpty;


class ProjectsLocationsCustomClasses extends \Google\Service\Resource
{
  
  public function create($parent, CreateCustomClassRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CustomClass::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], SpeechEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomClass::class);
  }
  
  public function listProjectsLocationsCustomClasses($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomClassesResponse::class);
  }
  
  public function patch($name, CustomClass $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomClass::class);
  }
}


class_alias(ProjectsLocationsCustomClasses::class, 'Google_Service_Speech_Resource_ProjectsLocationsCustomClasses');
