<?php


namespace Google\Service\Datastream;

class MongodbField extends \Google\Model
{
  
  public $field;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(MongodbField::class, 'Google_Service_Datastream_MongodbField');
