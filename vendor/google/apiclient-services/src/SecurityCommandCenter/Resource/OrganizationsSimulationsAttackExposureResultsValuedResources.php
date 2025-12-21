<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListValuedResourcesResponse;


class OrganizationsSimulationsAttackExposureResultsValuedResources extends \Google\Service\Resource
{
  
  public function listOrganizationsSimulationsAttackExposureResultsValuedResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListValuedResourcesResponse::class);
  }
}


class_alias(OrganizationsSimulationsAttackExposureResultsValuedResources::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsSimulationsAttackExposureResultsValuedResources');
