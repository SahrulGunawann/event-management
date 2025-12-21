<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\CancelOperationRequest;
use Google\Service\CloudHealthcare\HealthcareEmpty;
use Google\Service\CloudHealthcare\ListOperationsResponse;
use Google\Service\CloudHealthcare\Operation;


class ProjectsLocationsDatasetsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], HealthcareEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsDatasetsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsDatasetsOperations::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsOperations');
