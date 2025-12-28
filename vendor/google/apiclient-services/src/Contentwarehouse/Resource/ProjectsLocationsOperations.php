<?php


namespace Google\Service\Contentwarehouse\Resource;

use Google\Service\Contentwarehouse\GoogleLongrunningOperation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Contentwarehouse_Resource_ProjectsLocationsOperations');
