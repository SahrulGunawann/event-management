<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\CancelOperationRequest;
use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\Operation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CloudbuildEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsOperations');
