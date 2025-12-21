<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleLongrunningListOperationsResponse;
use Google\Service\Document\GoogleLongrunningOperation;
use Google\Service\Document\GoogleProtobufEmpty;


class Uiv1beta3ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listUiv1beta3ProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(Uiv1beta3ProjectsLocationsOperations::class, 'Google_Service_Document_Resource_Uiv1beta3ProjectsLocationsOperations');
