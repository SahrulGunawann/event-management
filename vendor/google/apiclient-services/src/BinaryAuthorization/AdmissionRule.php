<?php


namespace Google\Service\BinaryAuthorization;

class AdmissionRule extends \Google\Collection
{
  
  public const ENFORCEMENT_MODE_ENFORCEMENT_MODE_UNSPECIFIED = 'ENFORCEMENT_MODE_UNSPECIFIED';
  
  public const ENFORCEMENT_MODE_ENFORCED_BLOCK_AND_AUDIT_LOG = 'ENFORCED_BLOCK_AND_AUDIT_LOG';
  
  public const ENFORCEMENT_MODE_DRYRUN_AUDIT_LOG_ONLY = 'DRYRUN_AUDIT_LOG_ONLY';
  
  public const EVALUATION_MODE_EVALUATION_MODE_UNSPECIFIED = 'EVALUATION_MODE_UNSPECIFIED';
  
  public const EVALUATION_MODE_ALWAYS_ALLOW = 'ALWAYS_ALLOW';
  
  public const EVALUATION_MODE_REQUIRE_ATTESTATION = 'REQUIRE_ATTESTATION';
  
  public const EVALUATION_MODE_ALWAYS_DENY = 'ALWAYS_DENY';
  protected $collection_key = 'requireAttestationsBy';
  
  public $enforcementMode;
  
  public $evaluationMode;
  
  public $requireAttestationsBy;

  
  public function setEnforcementMode($enforcementMode)
  {
    $this->enforcementMode = $enforcementMode;
  }
  
  public function getEnforcementMode()
  {
    return $this->enforcementMode;
  }
  
  public function setEvaluationMode($evaluationMode)
  {
    $this->evaluationMode = $evaluationMode;
  }
  
  public function getEvaluationMode()
  {
    return $this->evaluationMode;
  }
  
  public function setRequireAttestationsBy($requireAttestationsBy)
  {
    $this->requireAttestationsBy = $requireAttestationsBy;
  }
  
  public function getRequireAttestationsBy()
  {
    return $this->requireAttestationsBy;
  }
}


class_alias(AdmissionRule::class, 'Google_Service_BinaryAuthorization_AdmissionRule');
