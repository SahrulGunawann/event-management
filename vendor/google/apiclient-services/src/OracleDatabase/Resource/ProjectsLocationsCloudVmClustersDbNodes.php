<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListDbNodesResponse;


class ProjectsLocationsCloudVmClustersDbNodes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsCloudVmClustersDbNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDbNodesResponse::class);
  }
}


class_alias(ProjectsLocationsCloudVmClustersDbNodes::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsCloudVmClustersDbNodes');
