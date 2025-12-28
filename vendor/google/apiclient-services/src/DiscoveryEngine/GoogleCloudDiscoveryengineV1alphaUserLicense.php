<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaUserLicense extends \Google\Model
{
  
  public const LICENSE_ASSIGNMENT_STATE_LICENSE_ASSIGNMENT_STATE_UNSPECIFIED = 'LICENSE_ASSIGNMENT_STATE_UNSPECIFIED';
  
  public const LICENSE_ASSIGNMENT_STATE_ASSIGNED = 'ASSIGNED';
  
  public const LICENSE_ASSIGNMENT_STATE_UNASSIGNED = 'UNASSIGNED';
  
  public const LICENSE_ASSIGNMENT_STATE_NO_LICENSE = 'NO_LICENSE';
  
  public const LICENSE_ASSIGNMENT_STATE_NO_LICENSE_ATTEMPTED_LOGIN = 'NO_LICENSE_ATTEMPTED_LOGIN';
  
  public const LICENSE_ASSIGNMENT_STATE_BLOCKED = 'BLOCKED';
  
  public $createTime;
  
  public $lastLoginTime;
  
  public $licenseAssignmentState;
  
  public $licenseConfig;
  
  public $updateTime;
  
  public $userPrincipal;
  
  public $userProfile;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLastLoginTime($lastLoginTime)
  {
    $this->lastLoginTime = $lastLoginTime;
  }
  
  public function getLastLoginTime()
  {
    return $this->lastLoginTime;
  }
  
  public function setLicenseAssignmentState($licenseAssignmentState)
  {
    $this->licenseAssignmentState = $licenseAssignmentState;
  }
  
  public function getLicenseAssignmentState()
  {
    return $this->licenseAssignmentState;
  }
  
  public function setLicenseConfig($licenseConfig)
  {
    $this->licenseConfig = $licenseConfig;
  }
  
  public function getLicenseConfig()
  {
    return $this->licenseConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserPrincipal($userPrincipal)
  {
    $this->userPrincipal = $userPrincipal;
  }
  
  public function getUserPrincipal()
  {
    return $this->userPrincipal;
  }
  
  public function setUserProfile($userProfile)
  {
    $this->userProfile = $userProfile;
  }
  
  public function getUserProfile()
  {
    return $this->userProfile;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaUserLicense::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaUserLicense');
