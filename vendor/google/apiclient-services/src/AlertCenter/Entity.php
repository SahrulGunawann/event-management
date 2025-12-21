<?php


namespace Google\Service\AlertCenter;

class Entity extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $link;
  
  public $name;
  
  public $values;

  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Entity::class, 'Google_Service_AlertCenter_Entity');
