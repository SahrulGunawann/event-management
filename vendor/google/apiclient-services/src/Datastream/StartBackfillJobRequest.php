<?php


namespace Google\Service\Datastream;

class StartBackfillJobRequest extends \Google\Model
{
  protected $eventFilterType = EventFilter::class;
  protected $eventFilterDataType = '';

  
  public function setEventFilter(EventFilter $eventFilter)
  {
    $this->eventFilter = $eventFilter;
  }
  
  public function getEventFilter()
  {
    return $this->eventFilter;
  }
}


class_alias(StartBackfillJobRequest::class, 'Google_Service_Datastream_StartBackfillJobRequest');
