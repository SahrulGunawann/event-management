<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ListLicenseConfigsUsageStatsResponse;


class ProjectsLocationsUserStoresLicenseConfigsUsageStats extends \Google\Service\Resource
{
  
  public function listProjectsLocationsUserStoresLicenseConfigsUsageStats($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDiscoveryengineV1ListLicenseConfigsUsageStatsResponse::class);
  }
}


class_alias(ProjectsLocationsUserStoresLicenseConfigsUsageStats::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsUserStoresLicenseConfigsUsageStats');
