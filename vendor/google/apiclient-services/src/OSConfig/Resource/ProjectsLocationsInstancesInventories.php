<?php


namespace Google\Service\OSConfig\Resource;

use Google\Service\OSConfig\Inventory;
use Google\Service\OSConfig\ListInventoriesResponse;


class ProjectsLocationsInstancesInventories extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Inventory::class);
  }
  
  public function listProjectsLocationsInstancesInventories($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInventoriesResponse::class);
  }
}


class_alias(ProjectsLocationsInstancesInventories::class, 'Google_Service_OSConfig_Resource_ProjectsLocationsInstancesInventories');
