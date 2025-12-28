<?php


namespace Google\Service\Testing;

class Metadata extends \Google\Model
{
  
  public $name;
  
  public $value;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Metadata::class, 'Google_Service_Testing_Metadata');
