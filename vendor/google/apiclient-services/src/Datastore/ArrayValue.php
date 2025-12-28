<?php


namespace Google\Service\Datastore;

class ArrayValue extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = Value::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ArrayValue::class, 'Google_Service_Datastore_ArrayValue');
