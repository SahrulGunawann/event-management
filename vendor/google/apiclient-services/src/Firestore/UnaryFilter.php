<?php


namespace Google\Service\Firestore;

class UnaryFilter extends \Google\Model
{
  
  public const OP_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OP_IS_NAN = 'IS_NAN';
  
  public const OP_IS_NULL = 'IS_NULL';
  
  public const OP_IS_NOT_NAN = 'IS_NOT_NAN';
  
  public const OP_IS_NOT_NULL = 'IS_NOT_NULL';
  protected $fieldType = FieldReference::class;
  protected $fieldDataType = '';
  
  public $op;

  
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
}


class_alias(UnaryFilter::class, 'Google_Service_Firestore_UnaryFilter');
