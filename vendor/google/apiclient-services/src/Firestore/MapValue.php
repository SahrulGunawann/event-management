<?php


namespace Google\Service\Firestore;

class MapValue extends \Google\Model
{
  protected $fieldsType = Value::class;
  protected $fieldsDataType = 'map';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(MapValue::class, 'Google_Service_Firestore_MapValue');
