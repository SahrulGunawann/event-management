<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesSignalComparison extends \Google\Model
{
  
  public const COMPARISON_OPERATOR_COMPARISON_OPERATOR_UNSPECIFIED = 'COMPARISON_OPERATOR_UNSPECIFIED';
  
  public const COMPARISON_OPERATOR_EQUAL = 'EQUAL';
  
  public const COMPARISON_OPERATOR_GREATER_THAN = 'GREATER_THAN';
  
  public const COMPARISON_OPERATOR_LESS_THAN = 'LESS_THAN';
  
  public const COMPARISON_OPERATOR_GREATER_THAN_OR_EQUAL_TO = 'GREATER_THAN_OR_EQUAL_TO';
  
  public const COMPARISON_OPERATOR_LESS_THAN_OR_EQUAL_TO = 'LESS_THAN_OR_EQUAL_TO';
  
  public const COMPARISON_OPERATOR_LIST_CONTAINS = 'LIST_CONTAINS';
  
  public $comparisonOperator;
  protected $comparisonValueType = AlgorithmRulesComparisonValue::class;
  protected $comparisonValueDataType = '';
  protected $signalType = AlgorithmRulesSignal::class;
  protected $signalDataType = '';

  
  public function setComparisonOperator($comparisonOperator)
  {
    $this->comparisonOperator = $comparisonOperator;
  }
  
  public function getComparisonOperator()
  {
    return $this->comparisonOperator;
  }
  
  public function setComparisonValue(AlgorithmRulesComparisonValue $comparisonValue)
  {
    $this->comparisonValue = $comparisonValue;
  }
  
  public function getComparisonValue()
  {
    return $this->comparisonValue;
  }
  
  public function setSignal(AlgorithmRulesSignal $signal)
  {
    $this->signal = $signal;
  }
  
  public function getSignal()
  {
    return $this->signal;
  }
}


class_alias(AlgorithmRulesSignalComparison::class, 'Google_Service_DisplayVideo_AlgorithmRulesSignalComparison');
