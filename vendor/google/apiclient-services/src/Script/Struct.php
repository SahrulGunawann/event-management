<?php


namespace Google\Service\Script;

class Struct extends \Google\Model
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


class_alias(Struct::class, 'Google_Service_Script_Struct');
