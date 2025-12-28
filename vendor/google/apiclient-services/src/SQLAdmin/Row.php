<?php


namespace Google\Service\SQLAdmin;

class Row extends \Google\Collection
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


class_alias(Row::class, 'Google_Service_SQLAdmin_Row');
