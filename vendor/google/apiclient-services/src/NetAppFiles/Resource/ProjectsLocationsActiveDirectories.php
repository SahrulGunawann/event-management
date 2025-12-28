<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\ActiveDirectory;
use Google\Service\NetAppFiles\ListActiveDirectoriesResponse;
use Google\Service\NetAppFiles\Operation;


class ProjectsLocationsActiveDirectories extends \Google\Service\Resource
{
  
  public function create($parent, ActiveDirectory $postBody, $optParams = [])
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
    return $this->call('get', [$params], ActiveDirectory::class);
  }
  
  public function listProjectsLocationsActiveDirectories($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListActiveDirectoriesResponse::class);
  }
  
  public function patch($name, ActiveDirectory $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsActiveDirectories::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsActiveDirectories');
