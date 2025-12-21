<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\Operation;


class ProjectsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(ProjectsOperations::class, 'Google_Service_Vision_Resource_ProjectsOperations');
