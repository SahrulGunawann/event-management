<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCalendarEventAnnotationData extends \Google\Model
{
  protected $calendarEventType = AppsDynamiteSharedCalendarEventAnnotationDataCalendarEvent::class;
  protected $calendarEventDataType = '';
  protected $eventCreationType = AppsDynamiteSharedCalendarEventAnnotationDataEventCreation::class;
  protected $eventCreationDataType = '';

  
  public function setCalendarEvent(AppsDynamiteSharedCalendarEventAnnotationDataCalendarEvent $calendarEvent)
  {
    $this->calendarEvent = $calendarEvent;
  }
  
  public function getCalendarEvent()
  {
    return $this->calendarEvent;
  }
  
  public function setEventCreation(AppsDynamiteSharedCalendarEventAnnotationDataEventCreation $eventCreation)
  {
    $this->eventCreation = $eventCreation;
  }
  
  public function getEventCreation()
  {
    return $this->eventCreation;
  }
}


class_alias(AppsDynamiteSharedCalendarEventAnnotationData::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCalendarEventAnnotationData');
