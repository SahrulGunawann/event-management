<?php


namespace Google\Service\GKEOnPrem\Resource;

use Google\Service\GKEOnPrem\ListOperationsResponse;
use Google\Service\GKEOnPrem\Operation;


class ProjectsLocationsVmwareClustersVmwareNodePoolsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsVmwareClustersVmwareNodePoolsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsVmwareClustersVmwareNodePoolsOperations::class, 'Google_Service_GKEOnPrem_Resource_ProjectsLocationsVmwareClustersVmwareNodePoolsOperations');
