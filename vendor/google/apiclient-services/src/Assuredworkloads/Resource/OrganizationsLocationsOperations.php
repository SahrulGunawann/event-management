<?php


namespace Google\Service\Assuredworkloads\Resource;

use Google\Service\Assuredworkloads\GoogleLongrunningListOperationsResponse;
use Google\Service\Assuredworkloads\GoogleLongrunningOperation;


class OrganizationsLocationsOperations extends \Google\Service\Resource
{
  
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


class_alias(OrganizationsLocationsOperations::class, 'Google_Service_Assuredworkloads_Resource_OrganizationsLocationsOperations');
