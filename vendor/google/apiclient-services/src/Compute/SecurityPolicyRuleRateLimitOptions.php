<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleRateLimitOptions extends \Google\Collection
{
  public const ENFORCE_ON_KEY_ALL = 'ALL';
  public const ENFORCE_ON_KEY_HTTP_COOKIE = 'HTTP_COOKIE';
  public const ENFORCE_ON_KEY_HTTP_HEADER = 'HTTP_HEADER';
  public const ENFORCE_ON_KEY_HTTP_PATH = 'HTTP_PATH';
  public const ENFORCE_ON_KEY_IP = 'IP';
  public const ENFORCE_ON_KEY_REGION_CODE = 'REGION_CODE';
  public const ENFORCE_ON_KEY_SNI = 'SNI';
  public const ENFORCE_ON_KEY_TLS_JA3_FINGERPRINT = 'TLS_JA3_FINGERPRINT';
  public const ENFORCE_ON_KEY_TLS_JA4_FINGERPRINT = 'TLS_JA4_FINGERPRINT';
  public const ENFORCE_ON_KEY_USER_IP = 'USER_IP';
  public const ENFORCE_ON_KEY_XFF_IP = 'XFF_IP';
  protected $collection_key = 'enforceOnKeyConfigs';
  
  public $banDurationSec;
  protected $banThresholdType = SecurityPolicyRuleRateLimitOptionsThreshold::class;
  protected $banThresholdDataType = '';
  
  public $conformAction;
  
  public $enforceOnKey;
  protected $enforceOnKeyConfigsType = SecurityPolicyRuleRateLimitOptionsEnforceOnKeyConfig::class;
  protected $enforceOnKeyConfigsDataType = 'array';
  
  public $enforceOnKeyName;
  
  public $exceedAction;
  protected $exceedRedirectOptionsType = SecurityPolicyRuleRedirectOptions::class;
  protected $exceedRedirectOptionsDataType = '';
  protected $rateLimitThresholdType = SecurityPolicyRuleRateLimitOptionsThreshold::class;
  protected $rateLimitThresholdDataType = '';

  
  public function setBanDurationSec($banDurationSec)
  {
    $this->banDurationSec = $banDurationSec;
  }
  
  public function getBanDurationSec()
  {
    return $this->banDurationSec;
  }
  
  public function setBanThreshold(SecurityPolicyRuleRateLimitOptionsThreshold $banThreshold)
  {
    $this->banThreshold = $banThreshold;
  }
  
  public function getBanThreshold()
  {
    return $this->banThreshold;
  }
  
  public function setConformAction($conformAction)
  {
    $this->conformAction = $conformAction;
  }
  
  public function getConformAction()
  {
    return $this->conformAction;
  }
  
  public function setEnforceOnKey($enforceOnKey)
  {
    $this->enforceOnKey = $enforceOnKey;
  }
  
  public function getEnforceOnKey()
  {
    return $this->enforceOnKey;
  }
  
  public function setEnforceOnKeyConfigs($enforceOnKeyConfigs)
  {
    $this->enforceOnKeyConfigs = $enforceOnKeyConfigs;
  }
  
  public function getEnforceOnKeyConfigs()
  {
    return $this->enforceOnKeyConfigs;
  }
  
  public function setEnforceOnKeyName($enforceOnKeyName)
  {
    $this->enforceOnKeyName = $enforceOnKeyName;
  }
  
  public function getEnforceOnKeyName()
  {
    return $this->enforceOnKeyName;
  }
  
  public function setExceedAction($exceedAction)
  {
    $this->exceedAction = $exceedAction;
  }
  
  public function getExceedAction()
  {
    return $this->exceedAction;
  }
  
  public function setExceedRedirectOptions(SecurityPolicyRuleRedirectOptions $exceedRedirectOptions)
  {
    $this->exceedRedirectOptions = $exceedRedirectOptions;
  }
  
  public function getExceedRedirectOptions()
  {
    return $this->exceedRedirectOptions;
  }
  
  public function setRateLimitThreshold(SecurityPolicyRuleRateLimitOptionsThreshold $rateLimitThreshold)
  {
    $this->rateLimitThreshold = $rateLimitThreshold;
  }
  
  public function getRateLimitThreshold()
  {
    return $this->rateLimitThreshold;
  }
}


class_alias(SecurityPolicyRuleRateLimitOptions::class, 'Google_Service_Compute_SecurityPolicyRuleRateLimitOptions');
