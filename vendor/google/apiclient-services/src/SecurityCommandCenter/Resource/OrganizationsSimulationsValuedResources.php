<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListValuedResourcesResponse;
use Google\Service\SecurityCommandCenter\ValuedResource;


class OrganizationsSimulationsValuedResources extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ValuedResource::class);
  }
  
  public function listOrganizationsSimulationsValuedResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListValuedResourcesResponse::class);
  }
}


class_alias(OrganizationsSimulationsValuedResources::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsSimulationsValuedResources');
