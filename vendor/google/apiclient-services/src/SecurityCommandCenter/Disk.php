<?php


namespace Google\Service\SecurityCommandCenter;

class Disk extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Disk::class, 'Google_Service_SecurityCommandCenter_Disk');
