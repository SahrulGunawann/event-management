<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonWebpageConditionInfo extends \Google\Model
{
  
  public const OPERAND_UNSPECIFIED = 'UNSPECIFIED';
  
  public const OPERAND_UNKNOWN = 'UNKNOWN';
  
  public const OPERAND_URL = 'URL';
  
  public const OPERAND_CATEGORY = 'CATEGORY';
  
  public const OPERAND_PAGE_TITLE = 'PAGE_TITLE';
  
  public const OPERAND_PAGE_CONTENT = 'PAGE_CONTENT';
  
  public const OPERAND_CUSTOM_LABEL = 'CUSTOM_LABEL';
  
  public const OPERATOR_UNSPECIFIED = 'UNSPECIFIED';
  
  public const OPERATOR_UNKNOWN = 'UNKNOWN';
  
  public const OPERATOR_EQUALS = 'EQUALS';
  
  public const OPERATOR_CONTAINS = 'CONTAINS';
  
  public $argument;
  
  public $operand;
  
  public $operator;

  
  public function setArgument($argument)
  {
    $this->argument = $argument;
  }
  
  public function getArgument()
  {
    return $this->argument;
  }
  
  public function setOperand($operand)
  {
    $this->operand = $operand;
  }
  
  public function getOperand()
  {
    return $this->operand;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
}


class_alias(GoogleAdsSearchads360V0CommonWebpageConditionInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonWebpageConditionInfo');
