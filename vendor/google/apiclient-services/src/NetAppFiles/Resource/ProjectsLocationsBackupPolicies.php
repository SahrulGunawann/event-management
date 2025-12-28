<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\BackupPolicy;
use Google\Service\NetAppFiles\ListBackupPoliciesResponse;
use Google\Service\NetAppFiles\Operation;


class ProjectsLocationsBackupPolicies extends \Google\Service\Resource
{
  
  public function create($parent, BackupPolicy $postBody, $optParams = [])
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
    return $this->call('get', [$params], BackupPolicy::class);
  }
  
  public function listProjectsLocationsBackupPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupPoliciesResponse::class);
  }
  
  public function patch($name, BackupPolicy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackupPolicies::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsBackupPolicies');
