<?php


namespace Google\Service\Spanner;

class Field extends \Google\Model
{
  
  public $name;
  protected $typeType = Type::class;
  protected $typeDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType(Type $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Field::class, 'Google_Service_Spanner_Field');
