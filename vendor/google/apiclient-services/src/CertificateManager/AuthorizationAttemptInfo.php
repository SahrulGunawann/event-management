<?php


namespace Google\Service\CertificateManager;

class AuthorizationAttemptInfo extends \Google\Model
{
  
  public const FAILURE_REASON_FAILURE_REASON_UNSPECIFIED = 'FAILURE_REASON_UNSPECIFIED';
  
  public const FAILURE_REASON_CONFIG = 'CONFIG';
  
  public const FAILURE_REASON_CAA = 'CAA';
  
  public const FAILURE_REASON_RATE_LIMITED = 'RATE_LIMITED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_AUTHORIZING = 'AUTHORIZING';
  
  public const STATE_AUTHORIZED = 'AUTHORIZED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $attemptTime;
  
  public $details;
  
  public $domain;
  
  public $failureReason;
  
  public $state;
  protected $troubleshootingType = Troubleshooting::class;
  protected $troubleshootingDataType = '';

  
  public function setAttemptTime($attemptTime)
  {
    $this->attemptTime = $attemptTime;
  }
  
  public function getAttemptTime()
  {
    return $this->attemptTime;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTroubleshooting(Troubleshooting $troubleshooting)
  {
    $this->troubleshooting = $troubleshooting;
  }
  
  public function getTroubleshooting()
  {
    return $this->troubleshooting;
  }
}


class_alias(AuthorizationAttemptInfo::class, 'Google_Service_CertificateManager_AuthorizationAttemptInfo');
