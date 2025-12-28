<?php


namespace Google\Service\TagManager;

class TagConsentSetting extends \Google\Model
{
  
  public const CONSENT_STATUS_notSet = 'notSet';
  
  public const CONSENT_STATUS_notNeeded = 'notNeeded';
  
  public const CONSENT_STATUS_needed = 'needed';
  
  public $consentStatus;
  protected $consentTypeType = Parameter::class;
  protected $consentTypeDataType = '';

  
  public function setConsentStatus($consentStatus)
  {
    $this->consentStatus = $consentStatus;
  }
  
  public function getConsentStatus()
  {
    return $this->consentStatus;
  }
  
  public function setConsentType(Parameter $consentType)
  {
    $this->consentType = $consentType;
  }
  
  public function getConsentType()
  {
    return $this->consentType;
  }
}


class_alias(TagConsentSetting::class, 'Google_Service_TagManager_TagConsentSetting');
