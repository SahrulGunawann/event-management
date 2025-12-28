<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\CancelOperationRequest;
use Google\Service\Logging\ListOperationsResponse;
use Google\Service\Logging\LoggingEmpty;
use Google\Service\Logging\Operation;


class OrganizationsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], LoggingEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listOrganizationsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(OrganizationsLocationsOperations::class, 'Google_Service_Logging_Resource_OrganizationsLocationsOperations');
