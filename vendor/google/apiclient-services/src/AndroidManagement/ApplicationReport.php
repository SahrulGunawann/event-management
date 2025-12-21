<?php


namespace Google\Service\AndroidManagement;

class ApplicationReport extends \Google\Collection
{
  
  public const APPLICATION_SOURCE_APPLICATION_SOURCE_UNSPECIFIED = 'APPLICATION_SOURCE_UNSPECIFIED';
  
  public const APPLICATION_SOURCE_SYSTEM_APP_FACTORY_VERSION = 'SYSTEM_APP_FACTORY_VERSION';
  
  public const APPLICATION_SOURCE_SYSTEM_APP_UPDATED_VERSION = 'SYSTEM_APP_UPDATED_VERSION';
  
  public const APPLICATION_SOURCE_INSTALLED_FROM_PLAY_STORE = 'INSTALLED_FROM_PLAY_STORE';
  
  public const APPLICATION_SOURCE_CUSTOM = 'CUSTOM';
  
  public const STATE_APPLICATION_STATE_UNSPECIFIED = 'APPLICATION_STATE_UNSPECIFIED';
  
  public const STATE_REMOVED = 'REMOVED';
  
  public const STATE_INSTALLED = 'INSTALLED';
  
  public const USER_FACING_TYPE_USER_FACING_TYPE_UNSPECIFIED = 'USER_FACING_TYPE_UNSPECIFIED';
  
  public const USER_FACING_TYPE_NOT_USER_FACING = 'NOT_USER_FACING';
  
  public const USER_FACING_TYPE_USER_FACING = 'USER_FACING';
  protected $collection_key = 'signingKeyCertFingerprints';
  
  public $applicationSource;
  
  public $displayName;
  protected $eventsType = ApplicationEvent::class;
  protected $eventsDataType = 'array';
  
  public $installerPackageName;
  protected $keyedAppStatesType = KeyedAppState::class;
  protected $keyedAppStatesDataType = 'array';
  
  public $packageName;
  
  public $packageSha256Hash;
  
  public $signingKeyCertFingerprints;
  
  public $state;
  
  public $userFacingType;
  
  public $versionCode;
  
  public $versionName;

  
  public function setApplicationSource($applicationSource)
  {
    $this->applicationSource = $applicationSource;
  }
  
  public function getApplicationSource()
  {
    return $this->applicationSource;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setInstallerPackageName($installerPackageName)
  {
    $this->installerPackageName = $installerPackageName;
  }
  
  public function getInstallerPackageName()
  {
    return $this->installerPackageName;
  }
  
  public function setKeyedAppStates($keyedAppStates)
  {
    $this->keyedAppStates = $keyedAppStates;
  }
  
  public function getKeyedAppStates()
  {
    return $this->keyedAppStates;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPackageSha256Hash($packageSha256Hash)
  {
    $this->packageSha256Hash = $packageSha256Hash;
  }
  
  public function getPackageSha256Hash()
  {
    return $this->packageSha256Hash;
  }
  
  public function setSigningKeyCertFingerprints($signingKeyCertFingerprints)
  {
    $this->signingKeyCertFingerprints = $signingKeyCertFingerprints;
  }
  
  public function getSigningKeyCertFingerprints()
  {
    return $this->signingKeyCertFingerprints;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUserFacingType($userFacingType)
  {
    $this->userFacingType = $userFacingType;
  }
  
  public function getUserFacingType()
  {
    return $this->userFacingType;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
  
  public function setVersionName($versionName)
  {
    $this->versionName = $versionName;
  }
  
  public function getVersionName()
  {
    return $this->versionName;
  }
}


class_alias(ApplicationReport::class, 'Google_Service_AndroidManagement_ApplicationReport');
