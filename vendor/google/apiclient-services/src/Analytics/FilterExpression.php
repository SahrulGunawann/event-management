<?php


namespace Google\Service\Analytics;

class FilterExpression extends \Google\Model
{
  
  public $caseSensitive;
  
  public $expressionValue;
  
  public $field;
  
  public $fieldIndex;
  
  public $kind;
  
  public $matchType;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
  
  public function setExpressionValue($expressionValue)
  {
    $this->expressionValue = $expressionValue;
  }
  
  public function getExpressionValue()
  {
    return $this->expressionValue;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setFieldIndex($fieldIndex)
  {
    $this->fieldIndex = $fieldIndex;
  }
  
  public function getFieldIndex()
  {
    return $this->fieldIndex;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
}


class_alias(FilterExpression::class, 'Google_Service_Analytics_FilterExpression');
