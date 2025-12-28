<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1AndroidAttributes extends \Google\Model
{
  
  public const OWNERSHIP_PRIVILEGE_OWNERSHIP_PRIVILEGE_UNSPECIFIED = 'OWNERSHIP_PRIVILEGE_UNSPECIFIED';
  
  public const OWNERSHIP_PRIVILEGE_DEVICE_ADMINISTRATOR = 'DEVICE_ADMINISTRATOR';
  
  public const OWNERSHIP_PRIVILEGE_PROFILE_OWNER = 'PROFILE_OWNER';
  
  public const OWNERSHIP_PRIVILEGE_DEVICE_OWNER = 'DEVICE_OWNER';
  
  public $ctsProfileMatch;
  
  public $enabledUnknownSources;
  
  public $hasPotentiallyHarmfulApps;
  
  public $ownerProfileAccount;
  
  public $ownershipPrivilege;
  
  public $supportsWorkProfile;
  
  public $verifiedBoot;
  
  public $verifyAppsEnabled;

  
  public function setCtsProfileMatch($ctsProfileMatch)
  {
    $this->ctsProfileMatch = $ctsProfileMatch;
  }
  
  public function getCtsProfileMatch()
  {
    return $this->ctsProfileMatch;
  }
  
  public function setEnabledUnknownSources($enabledUnknownSources)
  {
    $this->enabledUnknownSources = $enabledUnknownSources;
  }
  
  public function getEnabledUnknownSources()
  {
    return $this->enabledUnknownSources;
  }
  
  public function setHasPotentiallyHarmfulApps($hasPotentiallyHarmfulApps)
  {
    $this->hasPotentiallyHarmfulApps = $hasPotentiallyHarmfulApps;
  }
  
  public function getHasPotentiallyHarmfulApps()
  {
    return $this->hasPotentiallyHarmfulApps;
  }
  
  public function setOwnerProfileAccount($ownerProfileAccount)
  {
    $this->ownerProfileAccount = $ownerProfileAccount;
  }
  
  public function getOwnerProfileAccount()
  {
    return $this->ownerProfileAccount;
  }
  
  public function setOwnershipPrivilege($ownershipPrivilege)
  {
    $this->ownershipPrivilege = $ownershipPrivilege;
  }
  
  public function getOwnershipPrivilege()
  {
    return $this->ownershipPrivilege;
  }
  
  public function setSupportsWorkProfile($supportsWorkProfile)
  {
    $this->supportsWorkProfile = $supportsWorkProfile;
  }
  
  public function getSupportsWorkProfile()
  {
    return $this->supportsWorkProfile;
  }
  
  public function setVerifiedBoot($verifiedBoot)
  {
    $this->verifiedBoot = $verifiedBoot;
  }
  
  public function getVerifiedBoot()
  {
    return $this->verifiedBoot;
  }
  
  public function setVerifyAppsEnabled($verifyAppsEnabled)
  {
    $this->verifyAppsEnabled = $verifyAppsEnabled;
  }
  
  public function getVerifyAppsEnabled()
  {
    return $this->verifyAppsEnabled;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1AndroidAttributes::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1AndroidAttributes');
