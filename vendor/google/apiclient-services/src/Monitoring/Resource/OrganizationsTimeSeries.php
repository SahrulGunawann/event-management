<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListTimeSeriesResponse;


class OrganizationsTimeSeries extends \Google\Service\Resource
{
  
  public function listOrganizationsTimeSeries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTimeSeriesResponse::class);
  }
}


class_alias(OrganizationsTimeSeries::class, 'Google_Service_Monitoring_Resource_OrganizationsTimeSeries');
