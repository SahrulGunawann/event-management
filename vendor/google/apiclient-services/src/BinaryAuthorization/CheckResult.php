<?php


namespace Google\Service\BinaryAuthorization;

class CheckResult extends \Google\Model
{
  protected $allowlistResultType = AllowlistResult::class;
  protected $allowlistResultDataType = '';
  
  public $displayName;
  protected $evaluationResultType = EvaluationResult::class;
  protected $evaluationResultDataType = '';
  
  public $explanation;
  
  public $index;
  
  public $type;

  
  public function setAllowlistResult(AllowlistResult $allowlistResult)
  {
    $this->allowlistResult = $allowlistResult;
  }
  
  public function getAllowlistResult()
  {
    return $this->allowlistResult;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEvaluationResult(EvaluationResult $evaluationResult)
  {
    $this->evaluationResult = $evaluationResult;
  }
  
  public function getEvaluationResult()
  {
    return $this->evaluationResult;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(CheckResult::class, 'Google_Service_BinaryAuthorization_CheckResult');
