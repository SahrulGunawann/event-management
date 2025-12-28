<?php


namespace Google\Service\NetworkServices\Resource;

use Google\Service\NetworkServices\ListWasmPluginVersionsResponse;
use Google\Service\NetworkServices\Operation;
use Google\Service\NetworkServices\WasmPluginVersion;


class ProjectsLocationsWasmPluginsVersions extends \Google\Service\Resource
{
  
  public function create($parent, WasmPluginVersion $postBody, $optParams = [])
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
    return $this->call('get', [$params], WasmPluginVersion::class);
  }
  
  public function listProjectsLocationsWasmPluginsVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWasmPluginVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsWasmPluginsVersions::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsWasmPluginsVersions');
