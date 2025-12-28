<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1DeviceUser extends \Google\Model
{
  
  public const COMPROMISED_STATE_COMPROMISED_STATE_UNSPECIFIED = 'COMPROMISED_STATE_UNSPECIFIED';
  
  public const COMPROMISED_STATE_COMPROMISED = 'COMPROMISED';
  
  public const COMPROMISED_STATE_NOT_COMPROMISED = 'NOT_COMPROMISED';
  
  public const MANAGEMENT_STATE_MANAGEMENT_STATE_UNSPECIFIED = 'MANAGEMENT_STATE_UNSPECIFIED';
  
  public const MANAGEMENT_STATE_WIPING = 'WIPING';
  
  public const MANAGEMENT_STATE_WIPED = 'WIPED';
  
  public const MANAGEMENT_STATE_APPROVED = 'APPROVED';
  
  public const MANAGEMENT_STATE_BLOCKED = 'BLOCKED';
  
  public const MANAGEMENT_STATE_PENDING_APPROVAL = 'PENDING_APPROVAL';
  
  public const MANAGEMENT_STATE_UNENROLLED = 'UNENROLLED';
  
  public const PASSWORD_STATE_PASSWORD_STATE_UNSPECIFIED = 'PASSWORD_STATE_UNSPECIFIED';
  
  public const PASSWORD_STATE_PASSWORD_SET = 'PASSWORD_SET';
  
  public const PASSWORD_STATE_PASSWORD_NOT_SET = 'PASSWORD_NOT_SET';
  
  public $compromisedState;
  
  public $createTime;
  
  public $firstSyncTime;
  
  public $languageCode;
  
  public $lastSyncTime;
  
  public $managementState;
  
  public $name;
  
  public $passwordState;
  
  public $userAgent;
  
  public $userEmail;

  
  public function setCompromisedState($compromisedState)
  {
    $this->compromisedState = $compromisedState;
  }
  
  public function getCompromisedState()
  {
    return $this->compromisedState;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFirstSyncTime($firstSyncTime)
  {
    $this->firstSyncTime = $firstSyncTime;
  }
  
  public function getFirstSyncTime()
  {
    return $this->firstSyncTime;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
  
  public function setManagementState($managementState)
  {
    $this->managementState = $managementState;
  }
  
  public function getManagementState()
  {
    return $this->managementState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPasswordState($passwordState)
  {
    $this->passwordState = $passwordState;
  }
  
  public function getPasswordState()
  {
    return $this->passwordState;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1DeviceUser::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1DeviceUser');
