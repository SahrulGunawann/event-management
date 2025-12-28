<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListAttackPathsResponse;


class OrganizationsAttackPaths extends \Google\Service\Resource
{
  
  public function listOrganizationsAttackPaths($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttackPathsResponse::class);
  }
}


class_alias(OrganizationsAttackPaths::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsAttackPaths');
