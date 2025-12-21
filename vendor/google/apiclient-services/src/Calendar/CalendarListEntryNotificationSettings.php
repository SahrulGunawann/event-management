<?php


namespace Google\Service\Calendar;

class CalendarListEntryNotificationSettings extends \Google\Collection
{
  protected $collection_key = 'notifications';
  protected $notificationsType = CalendarNotification::class;
  protected $notificationsDataType = 'array';

  
  public function setNotifications($notifications)
  {
    $this->notifications = $notifications;
  }
  
  public function getNotifications()
  {
    return $this->notifications;
  }
}


class_alias(CalendarListEntryNotificationSettings::class, 'Google_Service_Calendar_CalendarListEntryNotificationSettings');
