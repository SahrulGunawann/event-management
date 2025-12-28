<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\ConnectorVersion;
use Google\Service\Connectors\ListConnectorVersionsResponse;


class ProjectsLocationsConnectorsGlobalProvidersConnectorsVersions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConnectorVersion::class);
  }
  
  public function listProjectsLocationsConnectorsGlobalProvidersConnectorsVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConnectorVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsConnectorsGlobalProvidersConnectorsVersions::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectorsGlobalProvidersConnectorsVersions');
