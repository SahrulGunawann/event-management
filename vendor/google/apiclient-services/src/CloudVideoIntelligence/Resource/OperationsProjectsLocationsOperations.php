<?php


namespace Google\Service\CloudVideoIntelligence\Resource;

use Google\Service\CloudVideoIntelligence\GoogleLongrunningOperation;
use Google\Service\CloudVideoIntelligence\GoogleProtobufEmpty;


class OperationsProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, $optParams = [])
  {
    $params = ['name' => $name];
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
}


class_alias(OperationsProjectsLocationsOperations::class, 'Google_Service_CloudVideoIntelligence_Resource_OperationsProjectsLocationsOperations');
