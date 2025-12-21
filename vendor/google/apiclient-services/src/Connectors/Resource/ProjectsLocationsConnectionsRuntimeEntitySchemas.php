<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\ListRuntimeEntitySchemasResponse;


class ProjectsLocationsConnectionsRuntimeEntitySchemas extends \Google\Service\Resource
{
  
  public function listProjectsLocationsConnectionsRuntimeEntitySchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRuntimeEntitySchemasResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsRuntimeEntitySchemas::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsRuntimeEntitySchemas');
