<?php


namespace Google\Service\CloudHealthcare;

class ConsentConfig extends \Google\Collection
{
  
  public const VERSION_CONSENT_ENFORCEMENT_VERSION_UNSPECIFIED = 'CONSENT_ENFORCEMENT_VERSION_UNSPECIFIED';
  
  public const VERSION_V1 = 'V1';
  protected $collection_key = 'enforcedAdminConsents';
  protected $accessDeterminationLogConfigType = AccessDeterminationLogConfig::class;
  protected $accessDeterminationLogConfigDataType = '';
  
  public $accessEnforced;
  protected $consentHeaderHandlingType = ConsentHeaderHandling::class;
  protected $consentHeaderHandlingDataType = '';
  
  public $enforcedAdminConsents;
  
  public $version;

  
  public function setAccessDeterminationLogConfig(AccessDeterminationLogConfig $accessDeterminationLogConfig)
  {
    $this->accessDeterminationLogConfig = $accessDeterminationLogConfig;
  }
  
  public function getAccessDeterminationLogConfig()
  {
    return $this->accessDeterminationLogConfig;
  }
  
  public function setAccessEnforced($accessEnforced)
  {
    $this->accessEnforced = $accessEnforced;
  }
  
  public function getAccessEnforced()
  {
    return $this->accessEnforced;
  }
  
  public function setConsentHeaderHandling(ConsentHeaderHandling $consentHeaderHandling)
  {
    $this->consentHeaderHandling = $consentHeaderHandling;
  }
  
  public function getConsentHeaderHandling()
  {
    return $this->consentHeaderHandling;
  }
  
  public function setEnforcedAdminConsents($enforcedAdminConsents)
  {
    $this->enforcedAdminConsents = $enforcedAdminConsents;
  }
  
  public function getEnforcedAdminConsents()
  {
    return $this->enforcedAdminConsents;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConsentConfig::class, 'Google_Service_CloudHealthcare_ConsentConfig');
