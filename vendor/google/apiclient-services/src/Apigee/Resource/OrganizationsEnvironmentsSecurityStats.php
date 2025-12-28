<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1QueryTabularStatsRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1QueryTabularStatsResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1QueryTimeSeriesStatsRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1QueryTimeSeriesStatsResponse;


class OrganizationsEnvironmentsSecurityStats extends \Google\Service\Resource
{
  
  public function queryTabularStats($orgenv, GoogleCloudApigeeV1QueryTabularStatsRequest $postBody, $optParams = [])
  {
    $params = ['orgenv' => $orgenv, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryTabularStats', [$params], GoogleCloudApigeeV1QueryTabularStatsResponse::class);
  }
  
  public function queryTimeSeriesStats($orgenv, GoogleCloudApigeeV1QueryTimeSeriesStatsRequest $postBody, $optParams = [])
  {
    $params = ['orgenv' => $orgenv, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryTimeSeriesStats', [$params], GoogleCloudApigeeV1QueryTimeSeriesStatsResponse::class);
  }
}


class_alias(OrganizationsEnvironmentsSecurityStats::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsSecurityStats');
