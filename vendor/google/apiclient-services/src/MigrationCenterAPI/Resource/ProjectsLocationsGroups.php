<?php


namespace Google\Service\MigrationCenterAPI\Resource;

use Google\Service\MigrationCenterAPI\AddAssetsToGroupRequest;
use Google\Service\MigrationCenterAPI\Group;
use Google\Service\MigrationCenterAPI\ListGroupsResponse;
use Google\Service\MigrationCenterAPI\Operation;
use Google\Service\MigrationCenterAPI\RemoveAssetsFromGroupRequest;


class ProjectsLocationsGroups extends \Google\Service\Resource
{
  
  public function addAssets($group, AddAssetsToGroupRequest $postBody, $optParams = [])
  {
    $params = ['group' => $group, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addAssets', [$params], Operation::class);
  }
  
  public function create($parent, Group $postBody, $optParams = [])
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
    return $this->call('get', [$params], Group::class);
  }
  
  public function listProjectsLocationsGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupsResponse::class);
  }
  
  public function patch($name, Group $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function removeAssets($group, RemoveAssetsFromGroupRequest $postBody, $optParams = [])
  {
    $params = ['group' => $group, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeAssets', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsGroups::class, 'Google_Service_MigrationCenterAPI_Resource_ProjectsLocationsGroups');
