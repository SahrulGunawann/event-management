<?php


namespace Google\Service\Datastore;

class PropertyFilter extends \Google\Model
{
  
  public const OP_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OP_LESS_THAN = 'LESS_THAN';
  
  public const OP_LESS_THAN_OR_EQUAL = 'LESS_THAN_OR_EQUAL';
  
  public const OP_GREATER_THAN = 'GREATER_THAN';
  
  public const OP_GREATER_THAN_OR_EQUAL = 'GREATER_THAN_OR_EQUAL';
  
  public const OP_EQUAL = 'EQUAL';
  
  public const OP_IN = 'IN';
  
  public const OP_NOT_EQUAL = 'NOT_EQUAL';
  
  public const OP_HAS_ANCESTOR = 'HAS_ANCESTOR';
  
  public const OP_NOT_IN = 'NOT_IN';
  
  public $op;
  protected $propertyType = PropertyReference::class;
  protected $propertyDataType = '';
  protected $valueType = Value::class;
  protected $valueDataType = '';

  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  
  public function setProperty(PropertyReference $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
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


class_alias(PropertyFilter::class, 'Google_Service_Datastore_PropertyFilter');
