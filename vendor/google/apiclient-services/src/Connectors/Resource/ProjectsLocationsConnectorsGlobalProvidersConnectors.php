<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\Connector;
use Google\Service\Connectors\ListConnectorsResponse;


class ProjectsLocationsConnectorsGlobalProvidersConnectors extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Connector::class);
  }
  
  public function listProjectsLocationsConnectorsGlobalProvidersConnectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConnectorsResponse::class);
  }
}


class_alias(ProjectsLocationsConnectorsGlobalProvidersConnectors::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectorsGlobalProvidersConnectors');
