<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\Operation;


class ProjectsLocationsConnectionsEntityTypesEntitieswithacls extends \Google\Service\Resource
{
  
  public function listProjectsLocationsConnectionsEntityTypesEntitieswithacls($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsConnectionsEntityTypesEntitieswithacls::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsEntityTypesEntitieswithacls');
