<?php


namespace Google\Service\Games;

class EventChild extends \Google\Model
{
  
  public $childId;
  
  public $kind;

  
  public function setChildId($childId)
  {
    $this->childId = $childId;
  }
  
  public function getChildId()
  {
    return $this->childId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(EventChild::class, 'Google_Service_Games_EventChild');
