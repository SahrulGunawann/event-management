<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\ListRuntimeActionSchemasResponse;


class ProjectsLocationsConnectionsRuntimeActionSchemas extends \Google\Service\Resource
{
  
  public function listProjectsLocationsConnectionsRuntimeActionSchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRuntimeActionSchemasResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsRuntimeActionSchemas::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsRuntimeActionSchemas');
