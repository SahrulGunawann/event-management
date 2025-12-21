<?php


namespace Google\Service\HangoutsChat;

class Group extends \Google\Model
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


class_alias(Group::class, 'Google_Service_HangoutsChat_Group');
