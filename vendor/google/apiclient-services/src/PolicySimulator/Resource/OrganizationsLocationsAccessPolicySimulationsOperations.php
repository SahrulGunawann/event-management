<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleLongrunningOperation;


class OrganizationsLocationsAccessPolicySimulationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(OrganizationsLocationsAccessPolicySimulationsOperations::class, 'Google_Service_PolicySimulator_Resource_OrganizationsLocationsAccessPolicySimulationsOperations');
