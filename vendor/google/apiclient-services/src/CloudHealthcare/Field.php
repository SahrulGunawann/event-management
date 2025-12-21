<?php


namespace Google\Service\CloudHealthcare;

class Field extends \Google\Model
{
  
  public $maxOccurs;
  
  public $minOccurs;
  
  public $name;
  
  public $table;
  
  public $type;

  
  public function setMaxOccurs($maxOccurs)
  {
    $this->maxOccurs = $maxOccurs;
  }
  
  public function getMaxOccurs()
  {
    return $this->maxOccurs;
  }
  
  public function setMinOccurs($minOccurs)
  {
    $this->minOccurs = $minOccurs;
  }
  
  public function getMinOccurs()
  {
    return $this->minOccurs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Field::class, 'Google_Service_CloudHealthcare_Field');
