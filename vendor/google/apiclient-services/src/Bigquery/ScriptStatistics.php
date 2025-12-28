<?php


namespace Google\Service\Bigquery;

class ScriptStatistics extends \Google\Collection
{
  
  public const EVALUATION_KIND_EVALUATION_KIND_UNSPECIFIED = 'EVALUATION_KIND_UNSPECIFIED';
  
  public const EVALUATION_KIND_STATEMENT = 'STATEMENT';
  
  public const EVALUATION_KIND_EXPRESSION = 'EXPRESSION';
  protected $collection_key = 'stackFrames';
  
  public $evaluationKind;
  protected $stackFramesType = ScriptStackFrame::class;
  protected $stackFramesDataType = 'array';

  
  public function setEvaluationKind($evaluationKind)
  {
    $this->evaluationKind = $evaluationKind;
  }
  
  public function getEvaluationKind()
  {
    return $this->evaluationKind;
  }
  
  public function setStackFrames($stackFrames)
  {
    $this->stackFrames = $stackFrames;
  }
  
  public function getStackFrames()
  {
    return $this->stackFrames;
  }
}


class_alias(ScriptStatistics::class, 'Google_Service_Bigquery_ScriptStatistics');
