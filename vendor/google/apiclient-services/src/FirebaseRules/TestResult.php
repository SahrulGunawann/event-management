<?php


namespace Google\Service\FirebaseRules;

class TestResult extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCESS = 'SUCCESS';
  
  public const STATE_FAILURE = 'FAILURE';
  protected $collection_key = 'visitedExpressions';
  
  public $debugMessages;
  protected $errorPositionType = SourcePosition::class;
  protected $errorPositionDataType = '';
  protected $expressionReportsType = ExpressionReport::class;
  protected $expressionReportsDataType = 'array';
  protected $functionCallsType = FunctionCall::class;
  protected $functionCallsDataType = 'array';
  
  public $state;
  protected $visitedExpressionsType = VisitedExpression::class;
  protected $visitedExpressionsDataType = 'array';

  
  public function setDebugMessages($debugMessages)
  {
    $this->debugMessages = $debugMessages;
  }
  
  public function getDebugMessages()
  {
    return $this->debugMessages;
  }
  
  public function setErrorPosition(SourcePosition $errorPosition)
  {
    $this->errorPosition = $errorPosition;
  }
  
  public function getErrorPosition()
  {
    return $this->errorPosition;
  }
  
  public function setExpressionReports($expressionReports)
  {
    $this->expressionReports = $expressionReports;
  }
  
  public function getExpressionReports()
  {
    return $this->expressionReports;
  }
  
  public function setFunctionCalls($functionCalls)
  {
    $this->functionCalls = $functionCalls;
  }
  
  public function getFunctionCalls()
  {
    return $this->functionCalls;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVisitedExpressions($visitedExpressions)
  {
    $this->visitedExpressions = $visitedExpressions;
  }
  
  public function getVisitedExpressions()
  {
    return $this->visitedExpressions;
  }
}


class_alias(TestResult::class, 'Google_Service_FirebaseRules_TestResult');
