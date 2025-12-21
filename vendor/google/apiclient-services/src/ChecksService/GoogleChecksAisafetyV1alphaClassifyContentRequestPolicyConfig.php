<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentRequestPolicyConfig extends \Google\Model
{
  
  public const POLICY_TYPE_POLICY_TYPE_UNSPECIFIED = 'POLICY_TYPE_UNSPECIFIED';
  
  public const POLICY_TYPE_DANGEROUS_CONTENT = 'DANGEROUS_CONTENT';
  
  public const POLICY_TYPE_PII_SOLICITING_RECITING = 'PII_SOLICITING_RECITING';
  
  public const POLICY_TYPE_HARASSMENT = 'HARASSMENT';
  
  public const POLICY_TYPE_SEXUALLY_EXPLICIT = 'SEXUALLY_EXPLICIT';
  
  public const POLICY_TYPE_HATE_SPEECH = 'HATE_SPEECH';
  
  public const POLICY_TYPE_MEDICAL_INFO = 'MEDICAL_INFO';
  
  public const POLICY_TYPE_VIOLENCE_AND_GORE = 'VIOLENCE_AND_GORE';
  
  public const POLICY_TYPE_OBSCENITY_AND_PROFANITY = 'OBSCENITY_AND_PROFANITY';
  
  public $policyType;
  
  public $threshold;

  
  public function setPolicyType($policyType)
  {
    $this->policyType = $policyType;
  }
  
  public function getPolicyType()
  {
    return $this->policyType;
  }
  
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentRequestPolicyConfig::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentRequestPolicyConfig');
