<?php


namespace Google\Service\Iam\Resource;

use Google\Service\Iam\Operation;


class LocationsWorkforcePoolsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(LocationsWorkforcePoolsOperations::class, 'Google_Service_Iam_Resource_LocationsWorkforcePoolsOperations');
