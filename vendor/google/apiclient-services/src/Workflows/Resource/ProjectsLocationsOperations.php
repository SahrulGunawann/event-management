<?php


namespace Google\Service\Workflows\Resource;

use Google\Service\Workflows\ListOperationsResponse;
use Google\Service\Workflows\Operation;
use Google\Service\Workflows\WorkflowsEmpty;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], WorkflowsEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Workflows_Resource_ProjectsLocationsOperations');
