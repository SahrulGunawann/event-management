<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSiteVerificationInfo extends \Google\Model
{
  
  public const SITE_VERIFICATION_STATE_SITE_VERIFICATION_STATE_UNSPECIFIED = 'SITE_VERIFICATION_STATE_UNSPECIFIED';
  
  public const SITE_VERIFICATION_STATE_VERIFIED = 'VERIFIED';
  
  public const SITE_VERIFICATION_STATE_UNVERIFIED = 'UNVERIFIED';
  
  public const SITE_VERIFICATION_STATE_EXEMPTED = 'EXEMPTED';
  
  public $siteVerificationState;
  
  public $verifyTime;

  
  public function setSiteVerificationState($siteVerificationState)
  {
    $this->siteVerificationState = $siteVerificationState;
  }
  
  public function getSiteVerificationState()
  {
    return $this->siteVerificationState;
  }
  
  public function setVerifyTime($verifyTime)
  {
    $this->verifyTime = $verifyTime;
  }
  
  public function getVerifyTime()
  {
    return $this->verifyTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSiteVerificationInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSiteVerificationInfo');
