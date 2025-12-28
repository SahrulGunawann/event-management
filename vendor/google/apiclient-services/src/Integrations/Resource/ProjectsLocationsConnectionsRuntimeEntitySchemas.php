<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListRuntimeEntitySchemasResponse;


class ProjectsLocationsConnectionsRuntimeEntitySchemas extends \Google\Service\Resource
{
  
  public function listProjectsLocationsConnectionsRuntimeEntitySchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListRuntimeEntitySchemasResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsRuntimeEntitySchemas::class, 'Google_Service_Integrations_Resource_ProjectsLocationsConnectionsRuntimeEntitySchemas');
