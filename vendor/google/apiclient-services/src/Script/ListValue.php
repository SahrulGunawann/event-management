<?php


namespace Google\Service\Script;

class ListValue extends \Google\Collection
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


class_alias(ListValue::class, 'Google_Service_Script_ListValue');
