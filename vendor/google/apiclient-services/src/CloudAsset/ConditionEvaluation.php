<?php


namespace Google\Service\CloudAsset;

class ConditionEvaluation extends \Google\Model
{
  
  public const EVALUATION_VALUE_EVALUATION_VALUE_UNSPECIFIED = 'EVALUATION_VALUE_UNSPECIFIED';
  
  public const EVALUATION_VALUE_TRUE = 'TRUE';
  
  public const EVALUATION_VALUE_FALSE = 'FALSE';
  
  public const EVALUATION_VALUE_CONDITIONAL = 'CONDITIONAL';
  
  public $evaluationValue;

  
  public function setEvaluationValue($evaluationValue)
  {
    $this->evaluationValue = $evaluationValue;
  }
  
  public function getEvaluationValue()
  {
    return $this->evaluationValue;
  }
}


class_alias(ConditionEvaluation::class, 'Google_Service_CloudAsset_ConditionEvaluation');
