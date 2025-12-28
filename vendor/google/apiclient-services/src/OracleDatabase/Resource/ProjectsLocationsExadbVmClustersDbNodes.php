<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbNodesResponse;


class ProjectsLocationsExadbVmClustersDbNodes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsExadbVmClustersDbNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbNodesResponse::class);
  }
}


class_alias(ProjectsLocationsExadbVmClustersDbNodes::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsExadbVmClustersDbNodes');
