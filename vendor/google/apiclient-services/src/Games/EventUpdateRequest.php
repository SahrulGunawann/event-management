<?php


namespace Google\Service\Games;

class EventUpdateRequest extends \Google\Model
{
  
  public $definitionId;
  
  public $kind;
  
  public $updateCount;

  
  public function setDefinitionId($definitionId)
  {
    $this->definitionId = $definitionId;
  }
  
  public function getDefinitionId()
  {
    return $this->definitionId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUpdateCount($updateCount)
  {
    $this->updateCount = $updateCount;
  }
  
  public function getUpdateCount()
  {
    return $this->updateCount;
  }
}


class_alias(EventUpdateRequest::class, 'Google_Service_Games_EventUpdateRequest');
