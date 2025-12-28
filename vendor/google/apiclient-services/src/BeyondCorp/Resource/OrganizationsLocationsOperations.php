<?php


namespace Google\Service\BeyondCorp\Resource;

use Google\Service\BeyondCorp\BeyondcorpEmpty;
use Google\Service\BeyondCorp\GoogleLongrunningCancelOperationRequest;
use Google\Service\BeyondCorp\GoogleLongrunningListOperationsResponse;
use Google\Service\BeyondCorp\GoogleLongrunningOperation;


class OrganizationsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleLongrunningCancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], BeyondcorpEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], BeyondcorpEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listOrganizationsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(OrganizationsLocationsOperations::class, 'Google_Service_BeyondCorp_Resource_OrganizationsLocationsOperations');
