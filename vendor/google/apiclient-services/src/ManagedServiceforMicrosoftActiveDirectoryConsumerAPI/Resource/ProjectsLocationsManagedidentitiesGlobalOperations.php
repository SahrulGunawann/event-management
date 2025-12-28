<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI\Resource;

use Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI\CancelOperationRequest;
use Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI\ListOperationsResponse;
use Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI\ManagedidentitiesEmpty;
use Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI\Operation;


class ProjectsLocationsManagedidentitiesGlobalOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], ManagedidentitiesEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManagedidentitiesEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsManagedidentitiesGlobalOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsManagedidentitiesGlobalOperations::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_Resource_ProjectsLocationsManagedidentitiesGlobalOperations');
