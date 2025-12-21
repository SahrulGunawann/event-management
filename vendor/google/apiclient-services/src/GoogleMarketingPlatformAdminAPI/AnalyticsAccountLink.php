<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class AnalyticsAccountLink extends \Google\Model
{
  
  public const LINK_VERIFICATION_STATE_LINK_VERIFICATION_STATE_UNSPECIFIED = 'LINK_VERIFICATION_STATE_UNSPECIFIED';
  
  public const LINK_VERIFICATION_STATE_LINK_VERIFICATION_STATE_VERIFIED = 'LINK_VERIFICATION_STATE_VERIFIED';
  
  public const LINK_VERIFICATION_STATE_LINK_VERIFICATION_STATE_NOT_VERIFIED = 'LINK_VERIFICATION_STATE_NOT_VERIFIED';
  
  public $analyticsAccount;
  
  public $displayName;
  
  public $linkVerificationState;
  
  public $name;

  
  public function setAnalyticsAccount($analyticsAccount)
  {
    $this->analyticsAccount = $analyticsAccount;
  }
  
  public function getAnalyticsAccount()
  {
    return $this->analyticsAccount;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLinkVerificationState($linkVerificationState)
  {
    $this->linkVerificationState = $linkVerificationState;
  }
  
  public function getLinkVerificationState()
  {
    return $this->linkVerificationState;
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


class_alias(AnalyticsAccountLink::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_AnalyticsAccountLink');
