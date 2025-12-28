<?php


namespace Google\Service\Looker\Resource;

use Google\Service\Looker\InstanceBackup;
use Google\Service\Looker\ListInstanceBackupsResponse;
use Google\Service\Looker\Operation;


class ProjectsLocationsInstancesBackups extends \Google\Service\Resource
{
  
  public function create($parent, InstanceBackup $postBody, $optParams = [])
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
    return $this->call('get', [$params], InstanceBackup::class);
  }
  
  public function listProjectsLocationsInstancesBackups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInstanceBackupsResponse::class);
  }
}


class_alias(ProjectsLocationsInstancesBackups::class, 'Google_Service_Looker_Resource_ProjectsLocationsInstancesBackups');
