<?php


namespace Google\Service\AlertCenter;

class UserChanges extends \Google\Model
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


class_alias(UserChanges::class, 'Google_Service_AlertCenter_UserChanges');
