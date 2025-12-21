<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1LicenseConfigUsageStats extends \Google\Model
{
  
  public $licenseConfig;
  
  public $usedLicenseCount;

  
  public function setLicenseConfig($licenseConfig)
  {
    $this->licenseConfig = $licenseConfig;
  }
  
  public function getLicenseConfig()
  {
    return $this->licenseConfig;
  }
  
  public function setUsedLicenseCount($usedLicenseCount)
  {
    $this->usedLicenseCount = $usedLicenseCount;
  }
  
  public function getUsedLicenseCount()
  {
    return $this->usedLicenseCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1LicenseConfigUsageStats::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1LicenseConfigUsageStats');
