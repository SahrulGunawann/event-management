<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\CancelOperationRequest;
use Google\Service\NetworkManagement\ListOperationsResponse;
use Google\Service\NetworkManagement\NetworkmanagementEmpty;
use Google\Service\NetworkManagement\Operation;


class ProjectsLocationsNetworkmanagementGlobalOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], NetworkmanagementEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], NetworkmanagementEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsNetworkmanagementGlobalOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkmanagementGlobalOperations::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkmanagementGlobalOperations');
