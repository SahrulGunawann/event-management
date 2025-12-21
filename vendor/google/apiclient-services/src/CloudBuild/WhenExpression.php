<?php


namespace Google\Service\CloudBuild;

class WhenExpression extends \Google\Collection
{
  
  public const EXPRESSION_OPERATOR_EXPRESSION_OPERATOR_UNSPECIFIED = 'EXPRESSION_OPERATOR_UNSPECIFIED';
  
  public const EXPRESSION_OPERATOR_IN = 'IN';
  
  public const EXPRESSION_OPERATOR_NOT_IN = 'NOT_IN';
  protected $collection_key = 'values';
  
  public $expressionOperator;
  
  public $input;
  
  public $values;

  
  public function setExpressionOperator($expressionOperator)
  {
    $this->expressionOperator = $expressionOperator;
  }
  
  public function getExpressionOperator()
  {
    return $this->expressionOperator;
  }
  
  public function setInput($input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(WhenExpression::class, 'Google_Service_CloudBuild_WhenExpression');
