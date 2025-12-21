<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleRateLimitOptionsEnforceOnKeyConfig extends \Google\Model
{
  public const ENFORCE_ON_KEY_TYPE_ALL = 'ALL';
  public const ENFORCE_ON_KEY_TYPE_HTTP_COOKIE = 'HTTP_COOKIE';
  public const ENFORCE_ON_KEY_TYPE_HTTP_HEADER = 'HTTP_HEADER';
  public const ENFORCE_ON_KEY_TYPE_HTTP_PATH = 'HTTP_PATH';
  public const ENFORCE_ON_KEY_TYPE_IP = 'IP';
  public const ENFORCE_ON_KEY_TYPE_REGION_CODE = 'REGION_CODE';
  public const ENFORCE_ON_KEY_TYPE_SNI = 'SNI';
  public const ENFORCE_ON_KEY_TYPE_TLS_JA3_FINGERPRINT = 'TLS_JA3_FINGERPRINT';
  public const ENFORCE_ON_KEY_TYPE_TLS_JA4_FINGERPRINT = 'TLS_JA4_FINGERPRINT';
  public const ENFORCE_ON_KEY_TYPE_USER_IP = 'USER_IP';
  public const ENFORCE_ON_KEY_TYPE_XFF_IP = 'XFF_IP';
  
  public $enforceOnKeyName;
  
  public $enforceOnKeyType;

  
  public function setEnforceOnKeyName($enforceOnKeyName)
  {
    $this->enforceOnKeyName = $enforceOnKeyName;
  }
  
  public function getEnforceOnKeyName()
  {
    return $this->enforceOnKeyName;
  }
  
  public function setEnforceOnKeyType($enforceOnKeyType)
  {
    $this->enforceOnKeyType = $enforceOnKeyType;
  }
  
  public function getEnforceOnKeyType()
  {
    return $this->enforceOnKeyType;
  }
}


class_alias(SecurityPolicyRuleRateLimitOptionsEnforceOnKeyConfig::class, 'Google_Service_Compute_SecurityPolicyRuleRateLimitOptionsEnforceOnKeyConfig');
