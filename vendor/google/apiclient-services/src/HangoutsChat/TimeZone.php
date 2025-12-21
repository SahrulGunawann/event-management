<?php


namespace Google\Service\HangoutsChat;

class TimeZone extends \Google\Model
{
  
  public $id;
  
  public $offset;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
}


class_alias(TimeZone::class, 'Google_Service_HangoutsChat_TimeZone');
