<?php


namespace Google\Service\Dfareporting;

class ListPopulationTerm extends \Google\Model
{
  public const OPERATOR_NUM_EQUALS = 'NUM_EQUALS';
  public const OPERATOR_NUM_LESS_THAN = 'NUM_LESS_THAN';
  public const OPERATOR_NUM_LESS_THAN_EQUAL = 'NUM_LESS_THAN_EQUAL';
  public const OPERATOR_NUM_GREATER_THAN = 'NUM_GREATER_THAN';
  public const OPERATOR_NUM_GREATER_THAN_EQUAL = 'NUM_GREATER_THAN_EQUAL';
  public const OPERATOR_STRING_EQUALS = 'STRING_EQUALS';
  public const OPERATOR_STRING_CONTAINS = 'STRING_CONTAINS';
  public const TYPE_CUSTOM_VARIABLE_TERM = 'CUSTOM_VARIABLE_TERM';
  public const TYPE_LIST_MEMBERSHIP_TERM = 'LIST_MEMBERSHIP_TERM';
  public const TYPE_REFERRER_TERM = 'REFERRER_TERM';
  
  public $contains;
  
  public $negation;
  
  public $operator;
  
  public $remarketingListId;
  
  public $type;
  
  public $value;
  
  public $variableFriendlyName;
  
  public $variableName;

  
  public function setContains($contains)
  {
    $this->contains = $contains;
  }
  
  public function getContains()
  {
    return $this->contains;
  }
  
  public function setNegation($negation)
  {
    $this->negation = $negation;
  }
  
  public function getNegation()
  {
    return $this->negation;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setRemarketingListId($remarketingListId)
  {
    $this->remarketingListId = $remarketingListId;
  }
  
  public function getRemarketingListId()
  {
    return $this->remarketingListId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVariableFriendlyName($variableFriendlyName)
  {
    $this->variableFriendlyName = $variableFriendlyName;
  }
  
  public function getVariableFriendlyName()
  {
    return $this->variableFriendlyName;
  }
  
  public function setVariableName($variableName)
  {
    $this->variableName = $variableName;
  }
  
  public function getVariableName()
  {
    return $this->variableName;
  }
}


class_alias(ListPopulationTerm::class, 'Google_Service_Dfareporting_ListPopulationTerm');
