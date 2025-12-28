<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListValuedResourcesResponse;


class OrganizationsValuedResources extends \Google\Service\Resource
{
  
  public function listOrganizationsValuedResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListValuedResourcesResponse::class);
  }
}


class_alias(OrganizationsValuedResources::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsValuedResources');
