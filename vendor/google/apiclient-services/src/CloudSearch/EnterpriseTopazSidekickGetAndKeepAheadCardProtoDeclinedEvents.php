<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickGetAndKeepAheadCardProtoDeclinedEvents extends \Google\Collection
{
  protected $collection_key = 'events';
  protected $eventsType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $eventsDataType = 'array';

  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
}


class_alias(EnterpriseTopazSidekickGetAndKeepAheadCardProtoDeclinedEvents::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickGetAndKeepAheadCardProtoDeclinedEvents');
