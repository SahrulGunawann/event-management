<?php


namespace Google\Service\Firestore;

class FieldFilter extends \Google\Model
{
  
  public const OP_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OP_LESS_THAN = 'LESS_THAN';
  
  public const OP_LESS_THAN_OR_EQUAL = 'LESS_THAN_OR_EQUAL';
  
  public const OP_GREATER_THAN = 'GREATER_THAN';
  
  public const OP_GREATER_THAN_OR_EQUAL = 'GREATER_THAN_OR_EQUAL';
  
  public const OP_EQUAL = 'EQUAL';
  
  public const OP_NOT_EQUAL = 'NOT_EQUAL';
  
  public const OP_ARRAY_CONTAINS = 'ARRAY_CONTAINS';
  
  public const OP_IN = 'IN';
  
  public const OP_ARRAY_CONTAINS_ANY = 'ARRAY_CONTAINS_ANY';
  
  public const OP_NOT_IN = 'NOT_IN';
  protected $fieldType = FieldReference::class;
  protected $fieldDataType = '';
  
  public $op;
  protected $valueType = Value::class;
  protected $valueDataType = '';

  
  public function setField(FieldReference $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  
  public function setValue(Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(FieldFilter::class, 'Google_Service_Firestore_FieldFilter');
