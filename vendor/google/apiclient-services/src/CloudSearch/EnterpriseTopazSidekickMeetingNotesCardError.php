<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickMeetingNotesCardError extends \Google\Model
{
  
  public const REASON_NONE = 'NONE';
  
  public const REASON_NOT_OWNER = 'NOT_OWNER';
  
  public const REASON_UNKNOWN = 'UNKNOWN';
  
  public $description;
  protected $eventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $eventDataType = '';
  
  public $reason;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEvent(EnterpriseTopazSidekickAgendaEntry $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(EnterpriseTopazSidekickMeetingNotesCardError::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickMeetingNotesCardError');
