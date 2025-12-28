<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\ListProvidersResponse;
use Google\Service\Connectors\Provider;


class ProjectsLocationsConnectorsGlobalProviders extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Provider::class);
  }
  
  public function listProjectsLocationsConnectorsGlobalProviders($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProvidersResponse::class);
  }
}


class_alias(ProjectsLocationsConnectorsGlobalProviders::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectorsGlobalProviders');
