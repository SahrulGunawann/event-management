<?php


namespace Google\Service\Firestore;

class Cursor extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $before;
  protected $valuesType = Value::class;
  protected $valuesDataType = 'array';

  
  public function setBefore($before)
  {
    $this->before = $before;
  }
  
  public function getBefore()
  {
    return $this->before;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(Cursor::class, 'Google_Service_Firestore_Cursor');
