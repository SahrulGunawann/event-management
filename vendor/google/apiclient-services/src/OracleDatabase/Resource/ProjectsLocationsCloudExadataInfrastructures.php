<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\CloudExadataInfrastructure;
use Google\Service\OracleDatabase\ListCloudExadataInfrastructuresResponse;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsCloudExadataInfrastructures extends \Google\Service\Resource
{
  
  public function create($parent, CloudExadataInfrastructure $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CloudExadataInfrastructure::class);
  }
  
  public function listProjectsLocationsCloudExadataInfrastructures($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCloudExadataInfrastructuresResponse::class);
  }
}


class_alias(ProjectsLocationsCloudExadataInfrastructures::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsCloudExadataInfrastructures');
