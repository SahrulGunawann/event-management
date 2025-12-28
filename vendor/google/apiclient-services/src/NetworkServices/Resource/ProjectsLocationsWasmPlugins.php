<?php


namespace Google\Service\NetworkServices\Resource;

use Google\Service\NetworkServices\ListWasmPluginsResponse;
use Google\Service\NetworkServices\Operation;
use Google\Service\NetworkServices\WasmPlugin;


class ProjectsLocationsWasmPlugins extends \Google\Service\Resource
{
  
  public function create($parent, WasmPlugin $postBody, $optParams = [])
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
    return $this->call('get', [$params], WasmPlugin::class);
  }
  
  public function listProjectsLocationsWasmPlugins($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWasmPluginsResponse::class);
  }
  
  public function patch($name, WasmPlugin $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsWasmPlugins::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsWasmPlugins');
