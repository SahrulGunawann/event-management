<?php


namespace Google\Service\Baremetalsolution\Resource;

use Google\Service\Baremetalsolution\Operation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Baremetalsolution_Resource_ProjectsLocationsOperations');
