<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleLongrunningListOperationsResponse;
use Google\Service\PolicySimulator\GoogleLongrunningOperation;


class OrganizationsLocationsReplaysOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listOrganizationsLocationsReplaysOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(OrganizationsLocationsReplaysOperations::class, 'Google_Service_PolicySimulator_Resource_OrganizationsLocationsReplaysOperations');
