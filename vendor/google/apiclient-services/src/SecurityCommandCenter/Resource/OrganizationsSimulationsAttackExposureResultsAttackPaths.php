<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListAttackPathsResponse;


class OrganizationsSimulationsAttackExposureResultsAttackPaths extends \Google\Service\Resource
{
  
  public function listOrganizationsSimulationsAttackExposureResultsAttackPaths($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttackPathsResponse::class);
  }
}


class_alias(OrganizationsSimulationsAttackExposureResultsAttackPaths::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsSimulationsAttackExposureResultsAttackPaths');
