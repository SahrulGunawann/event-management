<?php


namespace Google\Service\SQLAdmin;

class Column extends \Google\Model
{
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Column::class, 'Google_Service_SQLAdmin_Column');
