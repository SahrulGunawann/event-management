<?php


namespace Google\Service\Firestore;

class Sum extends \Google\Model
{
  protected $fieldType = FieldReference::class;
  protected $fieldDataType = '';

  
  public function setField(FieldReference $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(Sum::class, 'Google_Service_Firestore_Sum');
