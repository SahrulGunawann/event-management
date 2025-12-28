<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListLicenseConfigsUsageStatsResponse extends \Google\Collection
{
  protected $collection_key = 'licenseConfigUsageStats';
  protected $licenseConfigUsageStatsType = GoogleCloudDiscoveryengineV1LicenseConfigUsageStats::class;
  protected $licenseConfigUsageStatsDataType = 'array';

  
  public function setLicenseConfigUsageStats($licenseConfigUsageStats)
  {
    $this->licenseConfigUsageStats = $licenseConfigUsageStats;
  }
  
  public function getLicenseConfigUsageStats()
  {
    return $this->licenseConfigUsageStats;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListLicenseConfigsUsageStatsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListLicenseConfigsUsageStatsResponse');
