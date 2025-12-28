<?php


namespace Google\Service\CloudVideoIntelligence\Resource;

use Google\Service\CloudVideoIntelligence\GoogleLongrunningCancelOperationRequest;
use Google\Service\CloudVideoIntelligence\GoogleLongrunningListOperationsResponse;
use Google\Service\CloudVideoIntelligence\GoogleLongrunningOperation;
use Google\Service\CloudVideoIntelligence\GoogleProtobufEmpty;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleLongrunningCancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleProtobufEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_CloudVideoIntelligence_Resource_ProjectsLocationsOperations');
