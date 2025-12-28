<?php


namespace Google\Service\HomeGraphService;

class ReportStateAndNotificationDevice extends \Google\Model
{
  
  public $notifications;
  
  public $states;

  
  public function setNotifications($notifications)
  {
    $this->notifications = $notifications;
  }
  
  public function getNotifications()
  {
    return $this->notifications;
  }
  
  public function setStates($states)
  {
    $this->states = $states;
  }
  
  public function getStates()
  {
    return $this->states;
  }
}


class_alias(ReportStateAndNotificationDevice::class, 'Google_Service_HomeGraphService_ReportStateAndNotificationDevice');
