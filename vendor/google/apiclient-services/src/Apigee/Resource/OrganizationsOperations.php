<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleLongrunningListOperationsResponse;
use Google\Service\Apigee\GoogleLongrunningOperation;


class OrganizationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listOrganizationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(OrganizationsOperations::class, 'Google_Service_Apigee_Resource_OrganizationsOperations');
