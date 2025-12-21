<?php


namespace Google\Service\Games;

class EventUpdateResponse extends \Google\Collection
{
  protected $collection_key = 'playerEvents';
  protected $batchFailuresType = EventBatchRecordFailure::class;
  protected $batchFailuresDataType = 'array';
  protected $eventFailuresType = EventRecordFailure::class;
  protected $eventFailuresDataType = 'array';
  
  public $kind;
  protected $playerEventsType = PlayerEvent::class;
  protected $playerEventsDataType = 'array';

  
  public function setBatchFailures($batchFailures)
  {
    $this->batchFailures = $batchFailures;
  }
  
  public function getBatchFailures()
  {
    return $this->batchFailures;
  }
  
  public function setEventFailures($eventFailures)
  {
    $this->eventFailures = $eventFailures;
  }
  
  public function getEventFailures()
  {
    return $this->eventFailures;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPlayerEvents($playerEvents)
  {
    $this->playerEvents = $playerEvents;
  }
  
  public function getPlayerEvents()
  {
    return $this->playerEvents;
  }
}


class_alias(EventUpdateResponse::class, 'Google_Service_Games_EventUpdateResponse');
