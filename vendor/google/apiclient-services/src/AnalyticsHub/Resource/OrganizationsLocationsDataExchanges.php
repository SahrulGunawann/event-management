<?php


namespace Google\Service\AnalyticsHub\Resource;

use Google\Service\AnalyticsHub\ListOrgDataExchangesResponse;


class OrganizationsLocationsDataExchanges extends \Google\Service\Resource
{
  
  public function listOrganizationsLocationsDataExchanges($organization, $optParams = [])
  {
    $params = ['organization' => $organization];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOrgDataExchangesResponse::class);
  }
}


class_alias(OrganizationsLocationsDataExchanges::class, 'Google_Service_AnalyticsHub_Resource_OrganizationsLocationsDataExchanges');
