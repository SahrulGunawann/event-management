<?php


namespace Google\Service\CloudHealthcare;

class ConsentEvaluation extends \Google\Model
{
  
  public const EVALUATION_RESULT_EVALUATION_RESULT_UNSPECIFIED = 'EVALUATION_RESULT_UNSPECIFIED';
  
  public const EVALUATION_RESULT_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public const EVALUATION_RESULT_NO_MATCHING_POLICY = 'NO_MATCHING_POLICY';
  
  public const EVALUATION_RESULT_NO_SATISFIED_POLICY = 'NO_SATISFIED_POLICY';
  
  public const EVALUATION_RESULT_HAS_SATISFIED_POLICY = 'HAS_SATISFIED_POLICY';
  
  public $evaluationResult;

  
  public function setEvaluationResult($evaluationResult)
  {
    $this->evaluationResult = $evaluationResult;
  }
  
  public function getEvaluationResult()
  {
    return $this->evaluationResult;
  }
}


class_alias(ConsentEvaluation::class, 'Google_Service_CloudHealthcare_ConsentEvaluation');
