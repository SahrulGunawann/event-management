<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\CancelOperationRequest;
use Google\Service\Connectors\ConnectorsEmpty;
use Google\Service\Connectors\ListOperationsResponse;
use Google\Service\Connectors\Operation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], ConnectorsEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ConnectorsEmpty::class);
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


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Connectors_Resource_ProjectsLocationsOperations');
