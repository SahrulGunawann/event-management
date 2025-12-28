<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListAttackPathsResponse;


class OrganizationsSimulationsValuedResourcesAttackPaths extends \Google\Service\Resource
{
  
  public function listOrganizationsSimulationsValuedResourcesAttackPaths($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttackPathsResponse::class);
  }
}


class_alias(OrganizationsSimulationsValuedResourcesAttackPaths::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsSimulationsValuedResourcesAttackPaths');
