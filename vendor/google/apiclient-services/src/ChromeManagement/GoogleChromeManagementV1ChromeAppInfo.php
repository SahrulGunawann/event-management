<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ChromeAppInfo extends \Google\Collection
{
  
  public const TYPE_ITEM_TYPE_UNSPECIFIED = 'ITEM_TYPE_UNSPECIFIED';
  
  public const TYPE_EXTENSION = 'EXTENSION';
  
  public const TYPE_OTHERS = 'OTHERS';
  protected $collection_key = 'siteAccess';
  
  public $googleOwned;
  
  public $isCwsHosted;
  
  public $isExtensionPolicySupported;
  
  public $isKioskOnly;
  
  public $isTheme;
  
  public $kioskEnabled;
  
  public $manifestVersion;
  
  public $minUserCount;
  protected $permissionsType = GoogleChromeManagementV1ChromeAppPermission::class;
  protected $permissionsDataType = 'array';
  protected $siteAccessType = GoogleChromeManagementV1ChromeAppSiteAccess::class;
  protected $siteAccessDataType = 'array';
  
  public $supportEnabled;
  
  public $type;

  
  public function setGoogleOwned($googleOwned)
  {
    $this->googleOwned = $googleOwned;
  }
  
  public function getGoogleOwned()
  {
    return $this->googleOwned;
  }
  
  public function setIsCwsHosted($isCwsHosted)
  {
    $this->isCwsHosted = $isCwsHosted;
  }
  
  public function getIsCwsHosted()
  {
    return $this->isCwsHosted;
  }
  
  public function setIsExtensionPolicySupported($isExtensionPolicySupported)
  {
    $this->isExtensionPolicySupported = $isExtensionPolicySupported;
  }
  
  public function getIsExtensionPolicySupported()
  {
    return $this->isExtensionPolicySupported;
  }
  
  public function setIsKioskOnly($isKioskOnly)
  {
    $this->isKioskOnly = $isKioskOnly;
  }
  
  public function getIsKioskOnly()
  {
    return $this->isKioskOnly;
  }
  
  public function setIsTheme($isTheme)
  {
    $this->isTheme = $isTheme;
  }
  
  public function getIsTheme()
  {
    return $this->isTheme;
  }
  
  public function setKioskEnabled($kioskEnabled)
  {
    $this->kioskEnabled = $kioskEnabled;
  }
  
  public function getKioskEnabled()
  {
    return $this->kioskEnabled;
  }
  
  public function setManifestVersion($manifestVersion)
  {
    $this->manifestVersion = $manifestVersion;
  }
  
  public function getManifestVersion()
  {
    return $this->manifestVersion;
  }
  
  public function setMinUserCount($minUserCount)
  {
    $this->minUserCount = $minUserCount;
  }
  
  public function getMinUserCount()
  {
    return $this->minUserCount;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setSiteAccess($siteAccess)
  {
    $this->siteAccess = $siteAccess;
  }
  
  public function getSiteAccess()
  {
    return $this->siteAccess;
  }
  
  public function setSupportEnabled($supportEnabled)
  {
    $this->supportEnabled = $supportEnabled;
  }
  
  public function getSupportEnabled()
  {
    return $this->supportEnabled;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChromeManagementV1ChromeAppInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ChromeAppInfo');
