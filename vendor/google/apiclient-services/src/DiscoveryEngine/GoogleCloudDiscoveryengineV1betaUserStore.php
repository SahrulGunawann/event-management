<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaUserStore extends \Google\Model
{
  
  public $defaultLicenseConfig;
  
  public $displayName;
  
  public $enableExpiredLicenseAutoUpdate;
  
  public $enableLicenseAutoRegister;
  
  public $name;

  
  public function setDefaultLicenseConfig($defaultLicenseConfig)
  {
    $this->defaultLicenseConfig = $defaultLicenseConfig;
  }
  
  public function getDefaultLicenseConfig()
  {
    return $this->defaultLicenseConfig;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableExpiredLicenseAutoUpdate($enableExpiredLicenseAutoUpdate)
  {
    $this->enableExpiredLicenseAutoUpdate = $enableExpiredLicenseAutoUpdate;
  }
  
  public function getEnableExpiredLicenseAutoUpdate()
  {
    return $this->enableExpiredLicenseAutoUpdate;
  }
  
  public function setEnableLicenseAutoRegister($enableLicenseAutoRegister)
  {
    $this->enableLicenseAutoRegister = $enableLicenseAutoRegister;
  }
  
  public function getEnableLicenseAutoRegister()
  {
    return $this->enableLicenseAutoRegister;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaUserStore::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaUserStore');
