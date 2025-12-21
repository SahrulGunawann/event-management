<?php


namespace Google\Service\Sheets;

class BooleanCondition extends \Google\Collection
{
  
  public const TYPE_CONDITION_TYPE_UNSPECIFIED = 'CONDITION_TYPE_UNSPECIFIED';
  
  public const TYPE_NUMBER_GREATER = 'NUMBER_GREATER';
  
  public const TYPE_NUMBER_GREATER_THAN_EQ = 'NUMBER_GREATER_THAN_EQ';
  
  public const TYPE_NUMBER_LESS = 'NUMBER_LESS';
  
  public const TYPE_NUMBER_LESS_THAN_EQ = 'NUMBER_LESS_THAN_EQ';
  
  public const TYPE_NUMBER_EQ = 'NUMBER_EQ';
  
  public const TYPE_NUMBER_NOT_EQ = 'NUMBER_NOT_EQ';
  
  public const TYPE_NUMBER_BETWEEN = 'NUMBER_BETWEEN';
  
  public const TYPE_NUMBER_NOT_BETWEEN = 'NUMBER_NOT_BETWEEN';
  
  public const TYPE_TEXT_CONTAINS = 'TEXT_CONTAINS';
  
  public const TYPE_TEXT_NOT_CONTAINS = 'TEXT_NOT_CONTAINS';
  
  public const TYPE_TEXT_STARTS_WITH = 'TEXT_STARTS_WITH';
  
  public const TYPE_TEXT_ENDS_WITH = 'TEXT_ENDS_WITH';
  
  public const TYPE_TEXT_EQ = 'TEXT_EQ';
  
  public const TYPE_TEXT_IS_EMAIL = 'TEXT_IS_EMAIL';
  
  public const TYPE_TEXT_IS_URL = 'TEXT_IS_URL';
  
  public const TYPE_DATE_EQ = 'DATE_EQ';
  
  public const TYPE_DATE_BEFORE = 'DATE_BEFORE';
  
  public const TYPE_DATE_AFTER = 'DATE_AFTER';
  
  public const TYPE_DATE_ON_OR_BEFORE = 'DATE_ON_OR_BEFORE';
  
  public const TYPE_DATE_ON_OR_AFTER = 'DATE_ON_OR_AFTER';
  
  public const TYPE_DATE_BETWEEN = 'DATE_BETWEEN';
  
  public const TYPE_DATE_NOT_BETWEEN = 'DATE_NOT_BETWEEN';
  
  public const TYPE_DATE_IS_VALID = 'DATE_IS_VALID';
  
  public const TYPE_ONE_OF_RANGE = 'ONE_OF_RANGE';
  
  public const TYPE_ONE_OF_LIST = 'ONE_OF_LIST';
  
  public const TYPE_BLANK = 'BLANK';
  
  public const TYPE_NOT_BLANK = 'NOT_BLANK';
  
  public const TYPE_CUSTOM_FORMULA = 'CUSTOM_FORMULA';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_TEXT_NOT_EQ = 'TEXT_NOT_EQ';
  
  public const TYPE_DATE_NOT_EQ = 'DATE_NOT_EQ';
  
  public const TYPE_FILTER_EXPRESSION = 'FILTER_EXPRESSION';
  protected $collection_key = 'values';
  
  public $type;
  protected $valuesType = ConditionValue::class;
  protected $valuesDataType = 'array';

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(BooleanCondition::class, 'Google_Service_Sheets_BooleanCondition');
