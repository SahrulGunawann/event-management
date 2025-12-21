<?php


namespace Google\Service\CloudIAP;

class ReauthSettings extends \Google\Model
{
  
  public const METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  
  public const METHOD_LOGIN = 'LOGIN';
  
  public const METHOD_PASSWORD = 'PASSWORD';
  
  public const METHOD_SECURE_KEY = 'SECURE_KEY';
  
  public const METHOD_ENROLLED_SECOND_FACTORS = 'ENROLLED_SECOND_FACTORS';
  
  public const POLICY_TYPE_POLICY_TYPE_UNSPECIFIED = 'POLICY_TYPE_UNSPECIFIED';
  
  public const POLICY_TYPE_MINIMUM = 'MINIMUM';
  
  public const POLICY_TYPE_DEFAULT = 'DEFAULT';
  
  public $maxAge;
  
  public $method;
  
  public $policyType;

  
  public function setMaxAge($maxAge)
  {
    $this->maxAge = $maxAge;
  }
  
  public function getMaxAge()
  {
    return $this->maxAge;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPolicyType($policyType)
  {
    $this->policyType = $policyType;
  }
  
  public function getPolicyType()
  {
    return $this->policyType;
  }
}


class_alias(ReauthSettings::class, 'Google_Service_CloudIAP_ReauthSettings');
