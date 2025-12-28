<?php


namespace Google\Service\Firestore;

class Order extends \Google\Model
{
  
  public const DIRECTION_DIRECTION_UNSPECIFIED = 'DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_ASCENDING = 'ASCENDING';
  
  public const DIRECTION_DESCENDING = 'DESCENDING';
  
  public $direction;
  protected $fieldType = FieldReference::class;
  protected $fieldDataType = '';

  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setField(FieldReference $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(Order::class, 'Google_Service_Firestore_Order');
