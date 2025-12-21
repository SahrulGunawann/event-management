<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAgendaGroupCardProtoContext extends \Google\Model
{
  
  public const EVENTS_RESTRICT_NONE = 'NONE';
  
  public const EVENTS_RESTRICT_NEXT_MEETING = 'NEXT_MEETING';
  
  public $context;
  
  public $date;
  
  public $eventsRestrict;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setEventsRestrict($eventsRestrict)
  {
    $this->eventsRestrict = $eventsRestrict;
  }
  
  public function getEventsRestrict()
  {
    return $this->eventsRestrict;
  }
}


class_alias(EnterpriseTopazSidekickAgendaGroupCardProtoContext::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAgendaGroupCardProtoContext');
