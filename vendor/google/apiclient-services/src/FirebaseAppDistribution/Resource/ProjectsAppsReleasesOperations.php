<?php


namespace Google\Service\FirebaseAppDistribution\Resource;

use Google\Service\FirebaseAppDistribution\GoogleLongrunningCancelOperationRequest;
use Google\Service\FirebaseAppDistribution\GoogleLongrunningListOperationsResponse;
use Google\Service\FirebaseAppDistribution\GoogleLongrunningOperation;
use Google\Service\FirebaseAppDistribution\GoogleLongrunningWaitOperationRequest;
use Google\Service\FirebaseAppDistribution\GoogleProtobufEmpty;


class ProjectsAppsReleasesOperations extends \Google\Service\Resource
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
  
  public function listProjectsAppsReleasesOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
  
  public function wait($name, GoogleLongrunningWaitOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('wait', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsAppsReleasesOperations::class, 'Google_Service_FirebaseAppDistribution_Resource_ProjectsAppsReleasesOperations');
