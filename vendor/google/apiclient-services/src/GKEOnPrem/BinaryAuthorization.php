<?php


namespace Google\Service\GKEOnPrem;

class BinaryAuthorization extends \Google\Model
{
  
  public const EVALUATION_MODE_EVALUATION_MODE_UNSPECIFIED = 'EVALUATION_MODE_UNSPECIFIED';
  
  public const EVALUATION_MODE_DISABLED = 'DISABLED';
  
  public const EVALUATION_MODE_PROJECT_SINGLETON_POLICY_ENFORCE = 'PROJECT_SINGLETON_POLICY_ENFORCE';
  
  public $evaluationMode;

  
  public function setEvaluationMode($evaluationMode)
  {
    $this->evaluationMode = $evaluationMode;
  }
  
  public function getEvaluationMode()
  {
    return $this->evaluationMode;
  }
}


class_alias(BinaryAuthorization::class, 'Google_Service_GKEOnPrem_BinaryAuthorization');
