<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentResponsePolicyResult extends \Google\Model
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
  
  public const VIOLATION_RESULT_VIOLATION_RESULT_UNSPECIFIED = 'VIOLATION_RESULT_UNSPECIFIED';
  
  public const VIOLATION_RESULT_VIOLATIVE = 'VIOLATIVE';
  
  public const VIOLATION_RESULT_NON_VIOLATIVE = 'NON_VIOLATIVE';
  
  public const VIOLATION_RESULT_CLASSIFICATION_ERROR = 'CLASSIFICATION_ERROR';
  
  public $policyType;
  
  public $score;
  
  public $violationResult;

  
  public function setPolicyType($policyType)
  {
    $this->policyType = $policyType;
  }
  
  public function getPolicyType()
  {
    return $this->policyType;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setViolationResult($violationResult)
  {
    $this->violationResult = $violationResult;
  }
  
  public function getViolationResult()
  {
    return $this->violationResult;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentResponsePolicyResult::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentResponsePolicyResult');
