<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickConflictingEventsCardProto extends \Google\Collection
{
  protected $collection_key = 'conflictingEvent';
  protected $conflictingEventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $conflictingEventDataType = 'array';
  protected $mainEventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $mainEventDataType = '';

  
  public function setConflictingEvent($conflictingEvent)
  {
    $this->conflictingEvent = $conflictingEvent;
  }
  
  public function getConflictingEvent()
  {
    return $this->conflictingEvent;
  }
  
  public function setMainEvent(EnterpriseTopazSidekickAgendaEntry $mainEvent)
  {
    $this->mainEvent = $mainEvent;
  }
  
  public function getMainEvent()
  {
    return $this->mainEvent;
  }
}


class_alias(EnterpriseTopazSidekickConflictingEventsCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickConflictingEventsCardProto');
