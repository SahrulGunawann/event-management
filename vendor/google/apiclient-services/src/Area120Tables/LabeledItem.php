<?php


namespace Google\Service\Area120Tables;

class LabeledItem extends \Google\Model
{
  
  public $id;
  
  public $name;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(LabeledItem::class, 'Google_Service_Area120Tables_LabeledItem');
