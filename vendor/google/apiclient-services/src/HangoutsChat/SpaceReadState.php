<?php


namespace Google\Service\HangoutsChat;

class SpaceReadState extends \Google\Model
{
  
  public $lastReadTime;
  
  public $name;

  
  public function setLastReadTime($lastReadTime)
  {
    $this->lastReadTime = $lastReadTime;
  }
  
  public function getLastReadTime()
  {
    return $this->lastReadTime;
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


class_alias(SpaceReadState::class, 'Google_Service_HangoutsChat_SpaceReadState');
