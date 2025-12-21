<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoCondition extends \Google\Model
{
  public const OPERATOR_UNSET = 'UNSET';
  public const OPERATOR_EQUALS = 'EQUALS';
  public const OPERATOR_CONTAINS = 'CONTAINS';
  public const OPERATOR_LESS_THAN = 'LESS_THAN';
  public const OPERATOR_GREATER_THAN = 'GREATER_THAN';
  public const OPERATOR_EXISTS = 'EXISTS';
  public const OPERATOR_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  public const OPERATOR_IS_EMPTY = 'IS_EMPTY';
  public const OPERATOR_IS_NOT_EMPTY = 'IS_NOT_EMPTY';
  
  public $eventPropertyKey;
  
  public $operator;
  protected $valueType = EnterpriseCrmEventbusProtoValueType::class;
  protected $valueDataType = '';

  
  public function setEventPropertyKey($eventPropertyKey)
  {
    $this->eventPropertyKey = $eventPropertyKey;
  }
  
  public function getEventPropertyKey()
  {
    return $this->eventPropertyKey;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setValue(EnterpriseCrmEventbusProtoValueType $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnterpriseCrmEventbusProtoCondition::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoCondition');
