<?php


namespace Google\Service\Dfareporting;

class CreativeFieldValue extends \Google\Model
{
  
  public $id;
  
  public $kind;
  
  public $value;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CreativeFieldValue::class, 'Google_Service_Dfareporting_CreativeFieldValue');
