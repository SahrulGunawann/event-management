<?php


namespace Google\Service\GKEOnPrem\Resource;

use Google\Service\GKEOnPrem\ListOperationsResponse;
use Google\Service\GKEOnPrem\Operation;


class ProjectsLocationsBareMetalClustersBareMetalNodePoolsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsBareMetalClustersBareMetalNodePoolsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsBareMetalClustersBareMetalNodePoolsOperations::class, 'Google_Service_GKEOnPrem_Resource_ProjectsLocationsBareMetalClustersBareMetalNodePoolsOperations');
