<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Condition extends \Google\Model
{
  
  public const OPERATOR_RELATIONAL_OPERATOR_UNSPECIFIED = 'RELATIONAL_OPERATOR_UNSPECIFIED';
  
  public const OPERATOR_EQUAL_TO = 'EQUAL_TO';
  
  public const OPERATOR_NOT_EQUAL_TO = 'NOT_EQUAL_TO';
  
  public const OPERATOR_GREATER_THAN = 'GREATER_THAN';
  
  public const OPERATOR_LESS_THAN = 'LESS_THAN';
  
  public const OPERATOR_GREATER_THAN_OR_EQUALS = 'GREATER_THAN_OR_EQUALS';
  
  public const OPERATOR_LESS_THAN_OR_EQUALS = 'LESS_THAN_OR_EQUALS';
  
  public const OPERATOR_EXISTS = 'EXISTS';
  protected $fieldType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldDataType = '';
  
  public $operator;
  protected $valueType = GooglePrivacyDlpV2Value::class;
  protected $valueDataType = '';

  
  public function setField(GooglePrivacyDlpV2FieldId $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setValue(GooglePrivacyDlpV2Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GooglePrivacyDlpV2Condition::class, 'Google_Service_DLP_GooglePrivacyDlpV2Condition');
