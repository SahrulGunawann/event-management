<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\Operation;


class LocationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(LocationsOperations::class, 'Google_Service_Vision_Resource_LocationsOperations');
