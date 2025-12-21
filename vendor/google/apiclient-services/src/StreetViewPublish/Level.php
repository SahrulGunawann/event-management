<?php


namespace Google\Service\StreetViewPublish;

class Level extends \Google\Model
{
  
  public $name;
  
  public $number;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setNumber($number)
  {
    $this->number = $number;
  }
  public function getNumber()
  {
    return $this->number;
  }
}


class_alias(Level::class, 'Google_Service_StreetViewPublish_Level');
