<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ChromeBrowserProfile extends \Google\Model
{
  
  public const AFFILIATION_STATE_AFFILIATION_STATE_UNSPECIFIED = 'AFFILIATION_STATE_UNSPECIFIED';
  
  public const AFFILIATION_STATE_UNAFFILIATED_GENERIC = 'UNAFFILIATED_GENERIC';
  
  public const AFFILIATION_STATE_PROFILE_ONLY = 'PROFILE_ONLY';
  
  public const AFFILIATION_STATE_UNAFFILIATED_LOCAL_MACHINE = 'UNAFFILIATED_LOCAL_MACHINE';
  
  public const AFFILIATION_STATE_UNAFFILIATED_CLOUD_MACHINE = 'UNAFFILIATED_CLOUD_MACHINE';
  
  public const AFFILIATION_STATE_AFFILIATED_CLOUD_MANAGED = 'AFFILIATED_CLOUD_MANAGED';
  
  public const IDENTITY_PROVIDER_IDENTITY_PROVIDER_UNSPECIFIED = 'IDENTITY_PROVIDER_UNSPECIFIED';
  
  public const IDENTITY_PROVIDER_GOOGLE_IDENTITY_PROVIDER = 'GOOGLE_IDENTITY_PROVIDER';
  
  public const IDENTITY_PROVIDER_EXTERNAL_IDENTITY_PROVIDER = 'EXTERNAL_IDENTITY_PROVIDER';
  
  public $affiliationState;
  
  public $annotatedLocation;
  
  public $annotatedUser;
  protected $attestationCredentialType = GoogleChromeManagementVersionsV1AttestationCredential::class;
  protected $attestationCredentialDataType = '';
  
  public $browserChannel;
  
  public $browserVersion;
  protected $deviceInfoType = GoogleChromeManagementVersionsV1DeviceInfo::class;
  protected $deviceInfoDataType = '';
  
  public $displayName;
  
  public $etag;
  
  public $extensionCount;
  
  public $firstEnrollmentTime;
  
  public $identityProvider;
  
  public $lastActivityTime;
  
  public $lastPolicyFetchTime;
  
  public $lastPolicySyncTime;
  
  public $lastStatusReportTime;
  
  public $name;
  
  public $osPlatformType;
  
  public $osPlatformVersion;
  
  public $osVersion;
  
  public $policyCount;
  
  public $profileId;
  
  public $profilePermanentId;
  protected $reportingDataType = GoogleChromeManagementVersionsV1ReportingData::class;
  protected $reportingDataDataType = '';
  
  public $supportsFcmNotifications;
  
  public $userEmail;
  
  public $userId;

  
  public function setAffiliationState($affiliationState)
  {
    $this->affiliationState = $affiliationState;
  }
  
  public function getAffiliationState()
  {
    return $this->affiliationState;
  }
  
  public function setAnnotatedLocation($annotatedLocation)
  {
    $this->annotatedLocation = $annotatedLocation;
  }
  
  public function getAnnotatedLocation()
  {
    return $this->annotatedLocation;
  }
  
  public function setAnnotatedUser($annotatedUser)
  {
    $this->annotatedUser = $annotatedUser;
  }
  
  public function getAnnotatedUser()
  {
    return $this->annotatedUser;
  }
  
  public function setAttestationCredential(GoogleChromeManagementVersionsV1AttestationCredential $attestationCredential)
  {
    $this->attestationCredential = $attestationCredential;
  }
  
  public function getAttestationCredential()
  {
    return $this->attestationCredential;
  }
  
  public function setBrowserChannel($browserChannel)
  {
    $this->browserChannel = $browserChannel;
  }
  
  public function getBrowserChannel()
  {
    return $this->browserChannel;
  }
  
  public function setBrowserVersion($browserVersion)
  {
    $this->browserVersion = $browserVersion;
  }
  
  public function getBrowserVersion()
  {
    return $this->browserVersion;
  }
  
  public function setDeviceInfo(GoogleChromeManagementVersionsV1DeviceInfo $deviceInfo)
  {
    $this->deviceInfo = $deviceInfo;
  }
  
  public function getDeviceInfo()
  {
    return $this->deviceInfo;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExtensionCount($extensionCount)
  {
    $this->extensionCount = $extensionCount;
  }
  
  public function getExtensionCount()
  {
    return $this->extensionCount;
  }
  
  public function setFirstEnrollmentTime($firstEnrollmentTime)
  {
    $this->firstEnrollmentTime = $firstEnrollmentTime;
  }
  
  public function getFirstEnrollmentTime()
  {
    return $this->firstEnrollmentTime;
  }
  
  public function setIdentityProvider($identityProvider)
  {
    $this->identityProvider = $identityProvider;
  }
  
  public function getIdentityProvider()
  {
    return $this->identityProvider;
  }
  
  public function setLastActivityTime($lastActivityTime)
  {
    $this->lastActivityTime = $lastActivityTime;
  }
  
  public function getLastActivityTime()
  {
    return $this->lastActivityTime;
  }
  
  public function setLastPolicyFetchTime($lastPolicyFetchTime)
  {
    $this->lastPolicyFetchTime = $lastPolicyFetchTime;
  }
  
  public function getLastPolicyFetchTime()
  {
    return $this->lastPolicyFetchTime;
  }
  
  public function setLastPolicySyncTime($lastPolicySyncTime)
  {
    $this->lastPolicySyncTime = $lastPolicySyncTime;
  }
  
  public function getLastPolicySyncTime()
  {
    return $this->lastPolicySyncTime;
  }
  
  public function setLastStatusReportTime($lastStatusReportTime)
  {
    $this->lastStatusReportTime = $lastStatusReportTime;
  }
  
  public function getLastStatusReportTime()
  {
    return $this->lastStatusReportTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsPlatformType($osPlatformType)
  {
    $this->osPlatformType = $osPlatformType;
  }
  
  public function getOsPlatformType()
  {
    return $this->osPlatformType;
  }
  
  public function setOsPlatformVersion($osPlatformVersion)
  {
    $this->osPlatformVersion = $osPlatformVersion;
  }
  
  public function getOsPlatformVersion()
  {
    return $this->osPlatformVersion;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setPolicyCount($policyCount)
  {
    $this->policyCount = $policyCount;
  }
  
  public function getPolicyCount()
  {
    return $this->policyCount;
  }
  
  public function setProfileId($profileId)
  {
    $this->profileId = $profileId;
  }
  
  public function getProfileId()
  {
    return $this->profileId;
  }
  
  public function setProfilePermanentId($profilePermanentId)
  {
    $this->profilePermanentId = $profilePermanentId;
  }
  
  public function getProfilePermanentId()
  {
    return $this->profilePermanentId;
  }
  
  public function setReportingData(GoogleChromeManagementVersionsV1ReportingData $reportingData)
  {
    $this->reportingData = $reportingData;
  }
  
  public function getReportingData()
  {
    return $this->reportingData;
  }
  
  public function setSupportsFcmNotifications($supportsFcmNotifications)
  {
    $this->supportsFcmNotifications = $supportsFcmNotifications;
  }
  
  public function getSupportsFcmNotifications()
  {
    return $this->supportsFcmNotifications;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleChromeManagementVersionsV1ChromeBrowserProfile::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ChromeBrowserProfile');
