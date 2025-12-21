<?php


namespace Google\Service\Playdeveloperreporting\Resource;

use Google\Service\Playdeveloperreporting\GooglePlayDeveloperReportingV1beta1ReleaseFilterOptions;
use Google\Service\Playdeveloperreporting\GooglePlayDeveloperReportingV1beta1SearchAccessibleAppsResponse;


class Apps extends \Google\Service\Resource
{
  
  public function fetchReleaseFilterOptions($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('fetchReleaseFilterOptions', [$params], GooglePlayDeveloperReportingV1beta1ReleaseFilterOptions::class);
  }
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GooglePlayDeveloperReportingV1beta1SearchAccessibleAppsResponse::class);
  }
}


class_alias(Apps::class, 'Google_Service_Playdeveloperreporting_Resource_Apps');
