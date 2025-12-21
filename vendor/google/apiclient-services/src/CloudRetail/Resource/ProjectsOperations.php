<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleLongrunningListOperationsResponse;
use Google\Service\CloudRetail\GoogleLongrunningOperation;


class ProjectsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(ProjectsOperations::class, 'Google_Service_CloudRetail_Resource_ProjectsOperations');
