<?php


namespace Google\Service\HangoutsChat;

class CalendarEventLinkData extends \Google\Model
{
  
  public $calendarId;
  
  public $eventId;

  
  public function setCalendarId($calendarId)
  {
    $this->calendarId = $calendarId;
  }
  
  public function getCalendarId()
  {
    return $this->calendarId;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
}


class_alias(CalendarEventLinkData::class, 'Google_Service_HangoutsChat_CalendarEventLinkData');
