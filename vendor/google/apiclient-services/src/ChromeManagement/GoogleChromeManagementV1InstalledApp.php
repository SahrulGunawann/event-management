<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1InstalledApp extends \Google\Collection
{
  
  public const APP_INSTALL_TYPE_APP_INSTALL_TYPE_UNSPECIFIED = 'APP_INSTALL_TYPE_UNSPECIFIED';
  
  public const APP_INSTALL_TYPE_MULTIPLE = 'MULTIPLE';
  
  public const APP_INSTALL_TYPE_NORMAL = 'NORMAL';
  
  public const APP_INSTALL_TYPE_ADMIN = 'ADMIN';
  
  public const APP_INSTALL_TYPE_DEVELOPMENT = 'DEVELOPMENT';
  
  public const APP_INSTALL_TYPE_SIDELOAD = 'SIDELOAD';
  
  public const APP_INSTALL_TYPE_OTHER = 'OTHER';
  
  public const APP_SOURCE_APP_SOURCE_UNSPECIFIED = 'APP_SOURCE_UNSPECIFIED';
  
  public const APP_SOURCE_CHROME_WEBSTORE = 'CHROME_WEBSTORE';
  
  public const APP_SOURCE_PLAY_STORE = 'PLAY_STORE';
  
  public const APP_TYPE_APP_TYPE_UNSPECIFIED = 'APP_TYPE_UNSPECIFIED';
  
  public const APP_TYPE_EXTENSION = 'EXTENSION';
  
  public const APP_TYPE_APP = 'APP';
  
  public const APP_TYPE_THEME = 'THEME';
  
  public const APP_TYPE_HOSTED_APP = 'HOSTED_APP';
  
  public const APP_TYPE_ANDROID_APP = 'ANDROID_APP';
  protected $collection_key = 'permissions';
  
  public $appId;
  
  public $appInstallType;
  
  public $appSource;
  
  public $appType;
  
  public $browserDeviceCount;
  
  public $description;
  
  public $disabled;
  
  public $displayName;
  
  public $homepageUri;
  
  public $osUserCount;
  
  public $permissions;
  protected $riskAssessmentType = GoogleChromeManagementV1RiskAssessmentData::class;
  protected $riskAssessmentDataType = '';

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppInstallType($appInstallType)
  {
    $this->appInstallType = $appInstallType;
  }
  
  public function getAppInstallType()
  {
    return $this->appInstallType;
  }
  
  public function setAppSource($appSource)
  {
    $this->appSource = $appSource;
  }
  
  public function getAppSource()
  {
    return $this->appSource;
  }
  
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setBrowserDeviceCount($browserDeviceCount)
  {
    $this->browserDeviceCount = $browserDeviceCount;
  }
  
  public function getBrowserDeviceCount()
  {
    return $this->browserDeviceCount;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHomepageUri($homepageUri)
  {
    $this->homepageUri = $homepageUri;
  }
  
  public function getHomepageUri()
  {
    return $this->homepageUri;
  }
  
  public function setOsUserCount($osUserCount)
  {
    $this->osUserCount = $osUserCount;
  }
  
  public function getOsUserCount()
  {
    return $this->osUserCount;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setRiskAssessment(GoogleChromeManagementV1RiskAssessmentData $riskAssessment)
  {
    $this->riskAssessment = $riskAssessment;
  }
  
  public function getRiskAssessment()
  {
    return $this->riskAssessment;
  }
}


class_alias(GoogleChromeManagementV1InstalledApp::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1InstalledApp');
