<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickMeetingNotesCardRequest extends \Google\Collection
{
  protected $collection_key = 'canCreateFor';
  
  public $canCreateFor;
  protected $errorType = EnterpriseTopazSidekickMeetingNotesCardError::class;
  protected $errorDataType = '';
  protected $eventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $eventDataType = '';

  
  public function setCanCreateFor($canCreateFor)
  {
    $this->canCreateFor = $canCreateFor;
  }
  
  public function getCanCreateFor()
  {
    return $this->canCreateFor;
  }
  
  public function setError(EnterpriseTopazSidekickMeetingNotesCardError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setEvent(EnterpriseTopazSidekickAgendaEntry $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
}


class_alias(EnterpriseTopazSidekickMeetingNotesCardRequest::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickMeetingNotesCardRequest');
