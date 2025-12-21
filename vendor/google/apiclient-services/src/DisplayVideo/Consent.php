<?php


namespace Google\Service\DisplayVideo;

class Consent extends \Google\Model
{
  
  public const AD_PERSONALIZATION_CONSENT_STATUS_UNSPECIFIED = 'CONSENT_STATUS_UNSPECIFIED';
  
  public const AD_PERSONALIZATION_CONSENT_STATUS_GRANTED = 'CONSENT_STATUS_GRANTED';
  
  public const AD_PERSONALIZATION_CONSENT_STATUS_DENIED = 'CONSENT_STATUS_DENIED';
  
  public const AD_USER_DATA_CONSENT_STATUS_UNSPECIFIED = 'CONSENT_STATUS_UNSPECIFIED';
  
  public const AD_USER_DATA_CONSENT_STATUS_GRANTED = 'CONSENT_STATUS_GRANTED';
  
  public const AD_USER_DATA_CONSENT_STATUS_DENIED = 'CONSENT_STATUS_DENIED';
  
  public $adPersonalization;
  
  public $adUserData;

  
  public function setAdPersonalization($adPersonalization)
  {
    $this->adPersonalization = $adPersonalization;
  }
  
  public function getAdPersonalization()
  {
    return $this->adPersonalization;
  }
  
  public function setAdUserData($adUserData)
  {
    $this->adUserData = $adUserData;
  }
  
  public function getAdUserData()
  {
    return $this->adUserData;
  }
}


class_alias(Consent::class, 'Google_Service_DisplayVideo_Consent');
