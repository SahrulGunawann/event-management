<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\ListTargetProjectsResponse;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\TargetProject;


class ProjectsLocationsTargetProjects extends \Google\Service\Resource
{
  
  public function create($parent, TargetProject $postBody, $optParams = [])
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
    return $this->call('get', [$params], TargetProject::class);
  }
  
  public function listProjectsLocationsTargetProjects($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTargetProjectsResponse::class);
  }
  
  public function patch($name, TargetProject $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsTargetProjects::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsTargetProjects');
