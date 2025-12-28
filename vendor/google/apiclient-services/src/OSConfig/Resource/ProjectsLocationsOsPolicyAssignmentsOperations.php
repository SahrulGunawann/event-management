<?php


namespace Google\Service\OSConfig\Resource;

use Google\Service\OSConfig\CancelOperationRequest;
use Google\Service\OSConfig\Operation;
use Google\Service\OSConfig\OsconfigEmpty;


class ProjectsLocationsOsPolicyAssignmentsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], OsconfigEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsOsPolicyAssignmentsOperations::class, 'Google_Service_OSConfig_Resource_ProjectsLocationsOsPolicyAssignmentsOperations');
