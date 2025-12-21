<?php


namespace Google\Service\Dataflow;

class Step extends \Google\Model
{
  
  public $kind;
  
  public $name;
  
  public $properties;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(Step::class, 'Google_Service_Dataflow_Step');
