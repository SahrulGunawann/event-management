<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbSystemShapesResponse;


class ProjectsLocationsDbSystemShapes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDbSystemShapes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbSystemShapesResponse::class);
  }
}


class_alias(ProjectsLocationsDbSystemShapes::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsDbSystemShapes');
