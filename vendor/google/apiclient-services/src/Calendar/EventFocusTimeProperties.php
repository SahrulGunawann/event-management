<?php


namespace Google\Service\Calendar;

class EventFocusTimeProperties extends \Google\Model
{
  
  public $autoDeclineMode;
  
  public $chatStatus;
  
  public $declineMessage;

  
  public function setAutoDeclineMode($autoDeclineMode)
  {
    $this->autoDeclineMode = $autoDeclineMode;
  }
  
  public function getAutoDeclineMode()
  {
    return $this->autoDeclineMode;
  }
  
  public function setChatStatus($chatStatus)
  {
    $this->chatStatus = $chatStatus;
  }
  
  public function getChatStatus()
  {
    return $this->chatStatus;
  }
  
  public function setDeclineMessage($declineMessage)
  {
    $this->declineMessage = $declineMessage;
  }
  
  public function getDeclineMessage()
  {
    return $this->declineMessage;
  }
}


class_alias(EventFocusTimeProperties::class, 'Google_Service_Calendar_EventFocusTimeProperties');
