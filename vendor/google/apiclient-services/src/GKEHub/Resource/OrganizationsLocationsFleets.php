<?php


namespace Google\Service\GKEHub\Resource;

use Google\Service\GKEHub\ListFleetsResponse;


class OrganizationsLocationsFleets extends \Google\Service\Resource
{
  
  public function listOrganizationsLocationsFleets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFleetsResponse::class);
  }
}


class_alias(OrganizationsLocationsFleets::class, 'Google_Service_GKEHub_Resource_OrganizationsLocationsFleets');
